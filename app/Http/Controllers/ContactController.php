<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Entity;
use App\Models\Role;
use App\Models\Inbox;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class ContactController extends Controller
{


    public function index()
    {
        $contacts = Contact::with(['role', 'entities'])->orderBy('name')->paginate(20);
        return view('contacts.index', compact('contacts'));
    }

    public function create()
    {
        $roles = Role::all();
        $entities = Entity::all();
        $inboxes = Inbox::all();
        return view('contacts.create', compact('roles', 'entities', 'inboxes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:contacts',
            'role_id' => 'required|exists:roles,id',
            'password' => 'required|min:6',
            'phone' => 'nullable',
            'mobile' => 'nullable',
            'is_operator' => 'boolean',
            'entities' => 'array',
            'inboxes' => 'array',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $contact = Contact::create($validated);

        if (isset($validated['entities'])) {
            $contact->entities()->sync($validated['entities']);
        }

        if ($contact->is_operator && isset($validated['inboxes'])) {
            $contact->inboxes()->sync($validated['inboxes']);
        }

        return redirect()->route('contacts.index')->with('success', 'Contacto criado com sucesso!');
    }

   public function show(Contact $contact)
{
    if (!Auth::check() || !Auth::user()->is_operator) {
        abort(403);
    }

    $contact->load(['role', 'entities', 'inboxes', 'assignedTickets', 'createdTickets']);

    return view('contacts.show', compact('contact'));
}

    public function edit(Contact $contact)
    {
        $roles = Role::all();
        $entities = Entity::all();
        $inboxes = Inbox::all();
        return view('contacts.edit', compact('contact', 'roles', 'entities', 'inboxes'));
    }

    public function update(Request $request, Contact $contact)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:contacts,email,' . $contact->id,
            'role_id' => 'required|exists:roles,id',
            'phone' => 'nullable',
            'mobile' => 'nullable',
            'is_operator' => 'boolean',
            'entities' => 'array',
            'inboxes' => 'array',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        }

        $contact->update($validated);

        if (isset($validated['entities'])) {
            $contact->entities()->sync($validated['entities']);
        }

        if ($contact->is_operator && isset($validated['inboxes'])) {
            $contact->inboxes()->sync($validated['inboxes']);
        } elseif (!$contact->is_operator) {
            $contact->inboxes()->detach();
        }

        return redirect()->route('contacts.index')->with('success', 'Contacto atualizado com sucesso!');
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();
        return redirect()->route('contacts.index')->with('success', 'Contacto removido com sucesso!');
    }
}
