@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header do Contacto -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#e8e2d9] p-6">
        <div class="flex justify-between items-start">
            <div class="flex items-center space-x-4">
                <div class="w-16 h-16 bg-gradient-to-br from-[#d4a373] to-[#cc8b5c] rounded-2xl flex items-center justify-center text-white text-2xl font-bold">
                    {{ substr($contact->name, 0, 1) }}
                </div>
                <div>
                    <div class="flex items-center space-x-3">
                        <h2 class="text-2xl font-semibold text-[#2c2418]">{{ $contact->name }}</h2>
                        @if($contact->is_operator)
                            <span class="px-2.5 py-1 text-xs font-medium rounded-full bg-[#8a9b6e]/10 text-[#8a9b6e]">Operador</span>
                        @else
                            <span class="px-2.5 py-1 text-xs font-medium rounded-full bg-[#d4a373]/10 text-[#d4a373]">Cliente</span>
                        @endif
                    </div>
                    <p class="text-sm text-[#6b5b4a] mt-1">{{ $contact->email }}</p>
                </div>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('contacts.edit', $contact) }}" class="px-3 py-1.5 border border-[#e8e2d9] text-[#8a9b6e] rounded-lg text-sm hover:bg-[#faf8f5] transition-colors duration-200">
                    Editar
                </a>
                <form method="POST" action="{{ route('contacts.destroy', $contact) }}" class="inline" onsubmit="return confirm('Tem certeza?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3 py-1.5 border border-red-200 text-red-500 rounded-lg text-sm hover:bg-red-50 transition-colors duration-200">
                        Eliminar
                    </button>
                </form>
            </div>
        </div>

        <!-- Informações de Contacto -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6 pt-6 border-t border-[#e8e2d9]">
            <div>
                <p class="text-xs text-[#6b5b4a] uppercase tracking-wide">Função</p>
                <p class="text-sm font-medium text-[#2c2418] mt-1">{{ $contact->role->name }}</p>
            </div>
            <div>
                <p class="text-xs text-[#6b5b4a] uppercase tracking-wide">Telefone</p>
                <p class="text-sm text-[#2c2418] mt-1">{{ $contact->phone ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs text-[#6b5b4a] uppercase tracking-wide">Telemóvel</p>
                <p class="text-sm text-[#2c2418] mt-1">{{ $contact->mobile ?? '—' }}</p>
            </div>
        </div>

        <!-- Notas Internas -->
        @if($contact->internal_notes)
        <div class="mt-4 pt-4 border-t border-[#e8e2d9]">
            <p class="text-xs text-[#6b5b4a] uppercase tracking-wide mb-2">Notas Internas</p>
            <p class="text-sm text-[#2c2418] bg-[#faf8f5] p-3 rounded-xl italic">{{ $contact->internal_notes }}</p>
        </div>
        @endif
    </div>

    <!-- Entidades Associadas -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#e8e2d9] overflow-hidden">
        <div class="px-6 py-4 border-b border-[#e8e2d9] bg-[#faf8f5]">
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5 text-[#d4a373]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
                <h3 class="font-semibold text-[#2c2418]">Entidades</h3>
                <span class="px-2 py-0.5 text-xs rounded-full bg-[#d4a373]/10 text-[#d4a373]">{{ $contact->entities->count() }}</span>
            </div>
        </div>
        <div class="divide-y divide-[#e8e2d9]">
            @forelse($contact->entities as $entity)
            <div class="px-6 py-4 hover:bg-[#faf8f5] transition-colors duration-150">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="font-medium text-[#2c2418]">{{ $entity->name }}</p>
                        <p class="text-xs text-[#6b5b4a] font-mono mt-0.5">NIF: {{ $entity->nif }}</p>
                    </div>
                    <a href="{{ route('entities.show', $entity) }}" class="text-[#d4a373] hover:text-[#cc8b5c] text-sm">Ver entidade</a>
                </div>
            </div>
            @empty
            <div class="px-6 py-12 text-center text-[#6b5b4a]">
                <p>Nenhuma entidade associada a este contacto.</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Inboxes (apenas para operadores) -->
    @if($contact->is_operator)
    <div class="bg-white rounded-2xl shadow-sm border border-[#e8e2d9] overflow-hidden">
        <div class="px-6 py-4 border-b border-[#e8e2d9] bg-[#faf8f5]">
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5 text-[#d4a373]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                <h3 class="font-semibold text-[#2c2418]">Inboxes</h3>
                <span class="px-2 py-0.5 text-xs rounded-full bg-[#8a9b6e]/10 text-[#8a9b6e]">{{ $contact->inboxes->count() }}</span>
            </div>
        </div>
        <div class="divide-y divide-[#e8e2d9]">
            @forelse($contact->inboxes as $inbox)
            <div class="px-6 py-4 hover:bg-[#faf8f5] transition-colors duration-150">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="font-medium text-[#2c2418]">{{ $inbox->name }}</p>
                        <p class="text-xs text-[#6b5b4a] mt-0.5">{{ $inbox->description ?? 'Sem descrição' }}</p>
                    </div>
                    <a href="{{ route('inboxes.show', $inbox) }}" class="text-[#d4a373] hover:text-[#cc8b5c] text-sm">Ver inbox</a>
                </div>
            </div>
            @empty
            <div class="px-6 py-12 text-center text-[#6b5b4a]">
                <p>Nenhuma inbox associada a este operador.</p>
            </div>
            @endforelse
        </div>
    </div>
    @endif

    <!-- Tickets Criados -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#e8e2d9] overflow-hidden">
        <div class="px-6 py-4 border-b border-[#e8e2d9] bg-[#faf8f5]">
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5 text-[#d4a373]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                </svg>
                <h3 class="font-semibold text-[#2c2418]">Tickets Criados</h3>
                <span class="px-2 py-0.5 text-xs rounded-full bg-[#d4a373]/10 text-[#d4a373]">{{ $contact->createdTickets->count() }}</span>
            </div>
        </div>
        <div class="divide-y divide-[#e8e2d9]">
            @forelse($contact->createdTickets as $ticket)
            <div class="px-6 py-4 hover:bg-[#faf8f5] transition-colors duration-150">
                <div class="flex justify-between items-center">
                    <div>
                        <div class="flex items-center space-x-2">
                            <p class="font-mono text-sm font-medium text-[#2c2418]">{{ $ticket->ticket_number }}</p>
                            <span class="px-2 py-0.5 text-xs rounded-full" style="background-color: {{ $ticket->status->color }}15; color: {{ $ticket->status->color }}">
                                {{ $ticket->status->name }}
                            </span>
                        </div>
                        <p class="text-sm text-[#6b5b4a] mt-1">{{ $ticket->subject }}</p>
                        <p class="text-xs text-[#6b5b4a] mt-1">{{ $ticket->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <a href="{{ route('tickets.show', $ticket) }}" class="text-[#d4a373] hover:text-[#cc8b5c] text-sm">Ver ticket</a>
                </div>
            </div>
            @empty
            <div class="px-6 py-12 text-center text-[#6b5b4a]">
                <p>Nenhum ticket criado por este contacto.</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Tickets Atribuídos (apenas para operadores) -->
    @if($contact->is_operator && $contact->assignedTickets->count() > 0)
    <div class="bg-white rounded-2xl shadow-sm border border-[#e8e2d9] overflow-hidden">
        <div class="px-6 py-4 border-b border-[#e8e2d9] bg-[#faf8f5]">
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5 text-[#d4a373]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                <h3 class="font-semibold text-[#2c2418]">Tickets Atribuídos</h3>
                <span class="px-2 py-0.5 text-xs rounded-full bg-[#8a9b6e]/10 text-[#8a9b6e]">{{ $contact->assignedTickets->count() }}</span>
            </div>
        </div>
        <div class="divide-y divide-[#e8e2d9]">
            @foreach($contact->assignedTickets as $ticket)
            <div class="px-6 py-4 hover:bg-[#faf8f5] transition-colors duration-150">
                <div class="flex justify-between items-center">
                    <div>
                        <div class="flex items-center space-x-2">
                            <p class="font-mono text-sm font-medium text-[#2c2418]">{{ $ticket->ticket_number }}</p>
                            <span class="px-2 py-0.5 text-xs rounded-full" style="background-color: {{ $ticket->status->color }}15; color: {{ $ticket->status->color }}">
                                {{ $ticket->status->name }}
                            </span>
                        </div>
                        <p class="text-sm text-[#6b5b4a] mt-1">{{ $ticket->subject }}</p>
                    </div>
                    <a href="{{ route('tickets.show', $ticket) }}" class="text-[#d4a373] hover:text-[#cc8b5c] text-sm">Ver ticket</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
