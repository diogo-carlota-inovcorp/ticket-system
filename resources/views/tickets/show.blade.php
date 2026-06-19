@extends('layouts.app')

@section('content')
<div class="space-y-6 max-w-5xl mx-auto">
    <!-- Ticket Header -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#e8e2d9] p-6">
        <div class="flex justify-between items-start flex-wrap gap-4">
            <div>
                <div class="flex items-center space-x-3 mb-2 flex-wrap gap-2">
                    <h2 class="text-2xl font-semibold text-[#2c2418]">{{ $ticket->ticket_number }}</h2>
                    <span class="px-2.5 py-1 text-xs font-medium rounded-full" style="background-color: {{ $ticket->status->color }}15; color: {{ $ticket->status->color }}">
                        {{ $ticket->status->name }}
                    </span>
                </div>
                <h3 class="text-lg text-[#6b5b4a]">{{ $ticket->subject }}</h3>
            </div>

            <div class="flex space-x-2">
                @if(auth()->user()->is_operator || auth()->id() === $ticket->created_by_id)
                    <form method="POST" action="{{ route('tickets.destroy', $ticket) }}"
                          onsubmit="return confirm('Tem certeza que deseja eliminar este ticket?')"
                          class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-1.5 border border-red-200 text-red-500 rounded-lg text-sm hover:bg-red-50 transition-colors duration-200">
                            Eliminar
                        </button>
                    </form>
                @endif
                @if(auth()->user()->is_operator)
                    <button onclick="openAssignModal()" class="px-3 py-1.5 border border-[#e8e2d9] text-[#6b5b4a] rounded-lg text-sm hover:bg-[#faf8f5] transition-colors duration-200">
                        Atribuir
                    </button>
                    <button onclick="openStatusModal()" class="px-3 py-1.5 border border-[#e8e2d9] text-[#6b5b4a] rounded-lg text-sm hover:bg-[#faf8f5] transition-colors duration-200">
                        Alterar Estado
                    </button>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-5 mt-6 pt-6 border-t border-[#e8e2d9]">
            <div>
                <p class="text-xs text-[#6b5b4a] uppercase tracking-wide">Entidade</p>
                <p class="text-sm font-medium text-[#2c2418] mt-1">{{ $ticket->entity->name }}</p>
            </div>
            <div>
                <p class="text-xs text-[#6b5b4a] uppercase tracking-wide">Inbox</p>
                <p class="text-sm font-medium text-[#2c2418] mt-1">{{ $ticket->inbox->name }}</p>
            </div>
            <div>
                <p class="text-xs text-[#6b5b4a] uppercase tracking-wide">Tipo</p>
                <p class="text-sm font-medium text-[#2c2418] mt-1">{{ $ticket->type->name }}</p>
            </div>
            <div>
                <p class="text-xs text-[#6b5b4a] uppercase tracking-wide">Operador</p>
                <p class="text-sm font-medium text-[#2c2418] mt-1">{{ $ticket->assignedOperator->name ?? 'Não atribuído' }}</p>
            </div>
            <div>
                <p class="text-xs text-[#6b5b4a] uppercase tracking-wide">Criado por</p>
                <p class="text-sm font-medium text-[#2c2418] mt-1">{{ $ticket->createdBy->name }}</p>
            </div>
            <div>
                <p class="text-xs text-[#6b5b4a] uppercase tracking-wide">Data</p>
                <p class="text-sm font-medium text-[#2c2418] mt-1">{{ $ticket->created_at->format('d/m/Y H:i') }}</p>
            </div>
            @if($ticket->cc_emails)
            <div class="col-span-2">
                <p class="text-xs text-[#6b5b4a] uppercase tracking-wide">CC</p>
                <p class="text-sm font-medium text-[#2c2418] mt-1">{{ $ticket->cc_emails }}</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Mensagens -->
    <div class="space-y-4">
        @foreach($ticket->messages as $message)
        <div class="bg-white rounded-2xl shadow-sm border border-[#e8e2d9] p-6 transition-all duration-200 hover:shadow-md">
            <div class="flex justify-between items-start mb-4">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-gradient-to-br from-[#d4a373] to-[#cc8b5c] rounded-full flex items-center justify-center text-white text-sm font-medium">
                        {{ substr($message->author->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="font-medium text-[#2c2418]">{{ $message->author->name }}</p>
                        <p class="text-xs text-[#6b5b4a]">
                            {{ $message->author_type == 'operator' ? 'Operador' : 'Cliente' }}
                        </p>
                    </div>
                </div>
                <p class="text-xs text-[#6b5b4a]">{{ $message->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <div class="ml-11">
                <div class="whitespace-pre-wrap break-words text-[#2c2418] leading-relaxed">
                    {{ $message->content }}
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Responder -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#e8e2d9] p-6">
        <h4 class="text-lg font-medium text-[#2c2418] mb-4 flex items-center space-x-2">
            <svg class="w-5 h-5 text-[#d4a373]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path>
            </svg>
            <span>Responder</span>
        </h4>
        <form method="POST" action="{{ route('tickets.reply', $ticket) }}">
            @csrf
            <textarea name="message" rows="5" required
                      class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 transition-all duration-200"
                      placeholder="Digite sua resposta..."></textarea>
            <div class="mt-4 flex justify-end">
                <button type="submit" class="bg-[#d4a373] hover:bg-[#cc8b5c] text-white font-medium py-2.5 px-6 rounded-xl transition-all duration-200 shadow-sm hover:shadow-md">
                    Enviar Resposta
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modais mantêm o mesmo código mas com cores atualizadas -->
@if(auth()->user()->is_operator)
<div id="assignModal" class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-6 border w-96 shadow-xl rounded-2xl bg-white">
        <h3 class="text-lg font-semibold text-[#2c2418] mb-4">Atribuir Operador</h3>
        <form method="POST" action="{{ route('tickets.assign-operator', $ticket) }}">
            @csrf
            <select name="operator_id" required class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 mb-4">
                <option value="">Selecione...</option>
                @foreach($operators as $operator)
                    <option value="{{ $operator->id }}" {{ $ticket->assigned_operator_id == $operator->id ? 'selected' : '' }}>
                        {{ $operator->name }}
                    </option>
                @endforeach
            </select>
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="closeAssignModal()" class="px-4 py-2 border border-[#e8e2d9] rounded-xl hover:bg-[#faf8f5] transition">Cancelar</button>
                <button type="submit" class="px-4 py-2 bg-[#d4a373] text-white rounded-xl hover:bg-[#cc8b5c] transition">Atribuir</button>
            </div>
        </form>
    </div>
</div>

<div id="statusModal" class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-6 border w-96 shadow-xl rounded-2xl bg-white">
        <h3 class="text-lg font-semibold text-[#2c2418] mb-4">Alterar Estado</h3>
        <form method="POST" action="{{ route('tickets.change-status', $ticket) }}">
            @csrf
            <select name="status_id" required class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 mb-4">
                @foreach($statuses as $status)
                    <option value="{{ $status->id }}" {{ $ticket->status_id == $status->id ? 'selected' : '' }}>
                        {{ $status->name }}
                    </option>
                @endforeach
            </select>
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="closeStatusModal()" class="px-4 py-2 border border-[#e8e2d9] rounded-xl hover:bg-[#faf8f5] transition">Cancelar</button>
                <button type="submit" class="px-4 py-2 bg-[#d4a373] text-white rounded-xl hover:bg-[#cc8b5c] transition">Alterar</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAssignModal() { document.getElementById('assignModal').classList.remove('hidden'); }
function closeAssignModal() { document.getElementById('assignModal').classList.add('hidden'); }
function openStatusModal() { document.getElementById('statusModal').classList.remove('hidden'); }
function closeStatusModal() { document.getElementById('statusModal').classList.add('hidden'); }
</script>
@endif
@endsection
