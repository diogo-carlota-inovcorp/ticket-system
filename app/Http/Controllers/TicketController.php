<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Inbox;
use App\Models\TicketStatus;
use App\Models\TicketType;
use App\Models\Contact;
use App\Models\Entity;
use App\Notifications\TicketCreatedNotification;
use App\Notifications\TicketReplyNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        // Garantir que o user está logado
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $query = Ticket::with(['status', 'type', 'entity', 'assignedOperator', 'inbox']);

        if (Auth::user()->is_operator) {
            $inboxIds = Auth::user()->inboxes->pluck('id');
            $query->whereIn('inbox_id', $inboxIds);
        } else {
            $entityIds = Auth::user()->entities->pluck('id');
            $query->whereIn('entity_id', $entityIds);
        }

        // Filters
        if ($request->filled('inbox_id')) $query->where('inbox_id', $request->inbox_id);
        if ($request->filled('status_id')) $query->where('status_id', $request->status_id);
        if ($request->filled('type_id')) $query->where('type_id', $request->type_id);
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('ticket_number', 'LIKE', "%{$request->search}%")
                  ->orWhere('subject', 'LIKE', "%{$request->search}%");
            });
        }

        $tickets = $query->orderBy('created_at', 'desc')->paginate(20);
        $inboxes = Inbox::where('is_active', true)->get();
        $statuses = TicketStatus::all();
        $types = TicketType::all();
        $operators = Contact::where('is_operator', true)->get();
        $entities = Auth::user()->is_operator ? Entity::all() : Auth::user()->entities;

        return view('tickets.index', compact('tickets', 'inboxes', 'statuses', 'types', 'operators', 'entities'));
    }

    public function create()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $inboxes = Auth::user()->is_operator ? Auth::user()->inboxes : Inbox::where('is_active', true)->get();
        $types = TicketType::all();
        $entities = Auth::user()->is_operator ? Entity::all() : Auth::user()->entities;

        return view('tickets.create', compact('inboxes', 'types', 'entities'));
    }

    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'type_id' => 'required|exists:ticket_types,id',
            'inbox_id' => 'required|exists:inboxes,id',
            'entity_id' => 'required|exists:entities,id',
            'message' => 'required|string',
            'cc_emails' => 'nullable|string',
        ]);

        $ticket = Ticket::create([
            'subject' => $validated['subject'],
            'type_id' => $validated['type_id'],
            'inbox_id' => $validated['inbox_id'],
            'entity_id' => $validated['entity_id'],
            'cc_emails' => $validated['cc_emails'],
            'created_by_id' => Auth::id(),
            'status_id' => 1,
        ]);

        $ticket->addMessage(Auth::user(), $validated['message']);

        // 🔔 Enviar notificações de criação
        $this->sendTicketCreatedNotifications($ticket);

        return redirect()->route('tickets.show', $ticket)->with('success', 'Ticket criado com sucesso!');
    }

    public function show(Ticket $ticket)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (!Auth::user()->is_operator) {
            $entityIds = Auth::user()->entities->pluck('id');
            if (!$entityIds->contains($ticket->entity_id)) abort(403);
        }

        $ticket->load(['messages.author', 'status', 'type', 'entity', 'assignedOperator', 'inbox', 'logs']);
        $operators = Contact::where('is_operator', true)->get();
        $statuses = TicketStatus::all();

        return view('tickets.show', compact('ticket', 'operators', 'statuses'));
    }

    public function edit(Ticket $ticket)
    {
        abort(404);
    }

    public function update(Request $request, Ticket $ticket)
    {
        abort(404);
    }

    public function destroy(Ticket $ticket)
    {
        // Verificar permissões (apenas operadores ou criador do ticket)
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Apenas operadores ou o criador do ticket podem eliminar
        if (!Auth::user()->is_operator && Auth::id() !== $ticket->created_by_id) {
            abort(403, 'Não tem permissão para eliminar este ticket.');
        }

        // Guardar o número do ticket para a mensagem de sucesso
        $ticketNumber = $ticket->ticket_number;

        // Eliminar o ticket (as mensagens e logs serão eliminados em cascata)
        $ticket->delete();

        return redirect()->route('tickets.index')
            ->with('success', "Ticket {$ticketNumber} eliminado com sucesso!");
    }

    public function reply(Request $request, Ticket $ticket)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $request->validate(['message' => 'required|string']);
        $message = $ticket->addMessage(Auth::user(), $request->message);

        if ($ticket->status_id == 3) {
            $status = TicketStatus::where('name', 'Em Tratamento')->first();
            $ticket->changeStatus($status, Auth::user());
        }

        // 🔔 Enviar notificações de resposta
        $this->sendReplyNotifications($ticket, $message);

        return back()->with('success', 'Resposta adicionada com sucesso!');
    }

    public function changeStatus(Request $request, Ticket $ticket)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $request->validate(['status_id' => 'required|exists:ticket_statuses,id']);
        $status = TicketStatus::find($request->status_id);
        $ticket->changeStatus($status, Auth::user());
        return back()->with('success', 'Status atualizado com sucesso!');
    }

    public function assignOperator(Request $request, Ticket $ticket)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $request->validate(['operator_id' => 'required|exists:contacts,id']);
        $operator = Contact::find($request->operator_id);
        $ticket->assignOperator($operator);
        return back()->with('success', 'Operador atribuído com sucesso!');
    }

    /**
     * Enviar notificações de criação de ticket
     */
    private function sendTicketCreatedNotifications(Ticket $ticket)
    {
        $inbox = $ticket->inbox;
        $operators = $inbox->operators;

        // 1. Notificar operadores da inbox
        foreach ($operators as $operator) {
            // Não enviar para o criador se for operador
            if ($operator->id === $ticket->created_by_id) {
                continue;
            }

            try {
                $operator->notify(new TicketCreatedNotification($ticket, $operator->name));
                Log::info("Notificação enviada para operador: {$operator->email} - Ticket: {$ticket->ticket_number}");
            } catch (\Exception $e) {
                Log::error("Erro ao enviar notificação para {$operator->email}: " . $e->getMessage());
            }
        }

        // 2. Notificar emails em CC
        if ($ticket->cc_emails) {
            $ccEmails = array_map('trim', explode(',', $ticket->cc_emails));
            foreach ($ccEmails as $email) {
                if (empty($email)) continue;

                try {
                    // Criar um contacto temporário para enviar notificação
                    $tempContact = new Contact();
                    $tempContact->email = $email;
                    $tempContact->notify(new TicketCreatedNotification($ticket));
                    Log::info("Notificação enviada para CC: {$email}");
                } catch (\Exception $e) {
                    Log::error("Erro ao enviar notificação para CC {$email}: " . $e->getMessage());
                }
            }
        }

        // 3. Notificar o criador do ticket (se não for operador)
        if (!$ticket->createdBy->is_operator) {
            try {
                $ticket->createdBy->notify(new TicketCreatedNotification($ticket, $ticket->createdBy->name));
                Log::info("Notificação enviada para criador: {$ticket->createdBy->email}");
            } catch (\Exception $e) {
                Log::error("Erro ao enviar notificação para criador {$ticket->createdBy->email}: " . $e->getMessage());
            }
        }

        // 4. Notificar o operador atribuído (se existir e não for o criador)
        if ($ticket->assignedOperator && $ticket->assignedOperator->id !== $ticket->created_by_id) {
            try {
                $ticket->assignedOperator->notify(new TicketCreatedNotification($ticket, $ticket->assignedOperator->name));
                Log::info("Notificação enviada para operador atribuído: {$ticket->assignedOperator->email}");
            } catch (\Exception $e) {
                Log::error("Erro ao enviar notificação para operador atribuído {$ticket->assignedOperator->email}: " . $e->getMessage());
            }
        }
    }

    /**
     * Enviar notificações de resposta
     */
    private function sendReplyNotifications(Ticket $ticket, $message)
    {
        $replyAuthor = Auth::user();

        // 1. Notificar o criador do ticket (se não for o autor da resposta)
        if ($ticket->created_by_id !== $replyAuthor->id) {
            try {
                $ticket->createdBy->notify(new TicketReplyNotification($ticket, $message, $replyAuthor));
                Log::info("Notificação de resposta enviada para criador: {$ticket->createdBy->email}");
            } catch (\Exception $e) {
                Log::error("Erro ao enviar notificação de resposta para criador: " . $e->getMessage());
            }
        }

        // 2. Notificar operadores da inbox (exceto o autor da resposta)
        $operators = $ticket->inbox->operators;
        foreach ($operators as $operator) {
            // Não enviar para quem respondeu
            if ($operator->id === $replyAuthor->id) continue;
            // Não enviar para o criador se já foi notificado acima
            if ($operator->id === $ticket->created_by_id && !$operator->is_operator) continue;

            try {
                $operator->notify(new TicketReplyNotification($ticket, $message, $replyAuthor));
                Log::info("Notificação de resposta enviada para operador: {$operator->email}");
            } catch (\Exception $e) {
                Log::error("Erro ao enviar notificação de resposta para {$operator->email}: " . $e->getMessage());
            }
        }

        // 3. Notificar emails em CC
        if ($ticket->cc_emails) {
            $ccEmails = array_map('trim', explode(',', $ticket->cc_emails));
            foreach ($ccEmails as $email) {
                if (empty($email)) continue;

                try {
                    $tempContact = new Contact();
                    $tempContact->email = $email;
                    $tempContact->notify(new TicketReplyNotification($ticket, $message, $replyAuthor));
                    Log::info("Notificação de resposta enviada para CC: {$email}");
                } catch (\Exception $e) {
                    Log::error("Erro ao enviar notificação de resposta para CC {$email}: " . $e->getMessage());
                }
            }
        }

        // 4. Notificar o operador atribuído (se existir e não for o autor)
        if ($ticket->assignedOperator && $ticket->assignedOperator->id !== $replyAuthor->id) {
            try {
                $ticket->assignedOperator->notify(new TicketReplyNotification($ticket, $message, $replyAuthor));
                Log::info("Notificação de resposta enviada para operador atribuído: {$ticket->assignedOperator->email}");
            } catch (\Exception $e) {
                Log::error("Erro ao enviar notificação de resposta para operador atribuído: " . $e->getMessage());
            }
        }
    }
}
