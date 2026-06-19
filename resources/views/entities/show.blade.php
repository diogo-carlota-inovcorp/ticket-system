@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header da Entidade -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#e8e2d9] p-6">
        <div class="flex justify-between items-start">
            <div>
                <div class="flex items-center space-x-3 mb-2">
                    <div class="w-12 h-12 bg-gradient-to-br from-[#d4a373] to-[#cc8b5c] rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-semibold text-[#2c2418]">{{ $entity->name }}</h2>
                        <p class="text-sm text-[#6b5b4a] font-mono mt-0.5">NIF: {{ $entity->nif }}</p>
                    </div>
                </div>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('entities.edit', $entity) }}" class="px-3 py-1.5 border border-[#e8e2d9] text-[#8a9b6e] rounded-lg text-sm hover:bg-[#faf8f5] transition-colors duration-200">
                    Editar
                </a>
                <form method="POST" action="{{ route('entities.destroy', $entity) }}" class="inline" onsubmit="return confirm('Tem certeza?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3 py-1.5 border border-red-200 text-red-500 rounded-lg text-sm hover:bg-red-50 transition-colors duration-200">
                        Eliminar
                    </button>
                </form>
            </div>
        </div>

        <!-- Informações de Contacto -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-6 pt-6 border-t border-[#e8e2d9]">
            <div class="flex items-start space-x-3">
                <svg class="w-5 h-5 text-[#d4a373] mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                <div>
                    <p class="text-xs text-[#6b5b4a] uppercase tracking-wide">Email</p>
                    <p class="text-sm text-[#2c2418] mt-1">{{ $entity->email }}</p>
                </div>
            </div>
            <div class="flex items-start space-x-3">
                <svg class="w-5 h-5 text-[#d4a373] mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                </svg>
                <div>
                    <p class="text-xs text-[#6b5b4a] uppercase tracking-wide">Telefone</p>
                    <p class="text-sm text-[#2c2418] mt-1">{{ $entity->phone ?? '—' }}</p>
                </div>
            </div>
            <div class="flex items-start space-x-3">
                <svg class="w-5 h-5 text-[#d4a373] mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                </svg>
                <div>
                    <p class="text-xs text-[#6b5b4a] uppercase tracking-wide">Telemóvel</p>
                    <p class="text-sm text-[#2c2418] mt-1">{{ $entity->mobile ?? '—' }}</p>
                </div>
            </div>
            <div class="flex items-start space-x-3">
                <svg class="w-5 h-5 text-[#d4a373] mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.66 0 3-4 3-9s-1.34-9-3-9m0 18c-1.66 0-3-4-3-9s1.34-9 3-9"></path>
                </svg>
                <div>
                    <p class="text-xs text-[#6b5b4a] uppercase tracking-wide">Website</p>
                    <p class="text-sm text-[#d4a373] mt-1">
                        @if($entity->website)
                            <a href="{{ $entity->website }}" target="_blank" class="hover:underline">{{ $entity->website }}</a>
                        @else
                            —
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <!-- Notas Internas -->
        @if($entity->internal_notes)
        <div class="mt-5 pt-5 border-t border-[#e8e2d9]">
            <div class="flex items-start space-x-3">
                <svg class="w-5 h-5 text-[#d4a373] mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <div class="flex-1">
                    <p class="text-xs text-[#6b5b4a] uppercase tracking-wide">Notas Internas</p>
                    <p class="text-sm text-[#2c2418] mt-1 bg-[#faf8f5] p-3 rounded-xl italic">{{ $entity->internal_notes }}</p>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Contactos Associados -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#e8e2d9] overflow-hidden">
        <div class="px-6 py-4 border-b border-[#e8e2d9] bg-[#faf8f5]">
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5 text-[#d4a373]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                <h3 class="font-semibold text-[#2c2418]">Contactos Associados</h3>
                <span class="px-2 py-0.5 text-xs rounded-full bg-[#d4a373]/10 text-[#d4a373]">{{ $entity->contacts->count() }}</span>
            </div>
        </div>
        <div class="divide-y divide-[#e8e2d9]">
            @forelse($entity->contacts as $contact)
            <div class="px-6 py-4 hover:bg-[#faf8f5] transition-colors duration-150">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="font-medium text-[#2c2418]">{{ $contact->name }}</p>
                        <div class="flex items-center space-x-3 mt-1">
                            <span class="text-xs text-[#6b5b4a]">{{ $contact->email }}</span>
                            @if($contact->phone)
                            <span class="text-xs text-[#6b5b4a]">• {{ $contact->phone }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="px-2 py-0.5 text-xs rounded-full {{ $contact->is_operator ? 'bg-[#8a9b6e]/10 text-[#8a9b6e]' : 'bg-[#d4a373]/10 text-[#d4a373]' }}">
                            {{ $contact->is_operator ? 'Operador' : 'Cliente' }}
                        </span>
                        <a href="{{ route('contacts.show', $contact) }}" class="text-[#d4a373] hover:text-[#cc8b5c] text-sm">Ver</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="px-6 py-12 text-center text-[#6b5b4a]">
                <p>Nenhum contacto associado a esta entidade.</p>
                <a href="{{ route('contacts.create') }}" class="inline-block mt-2 text-[#d4a373] hover:text-[#cc8b5c] text-sm">Adicionar contacto</a>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Tickets Associados -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#e8e2d9] overflow-hidden">
        <div class="px-6 py-4 border-b border-[#e8e2d9] bg-[#faf8f5]">
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5 text-[#d4a373]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                </svg>
                <h3 class="font-semibold text-[#2c2418]">Tickets</h3>
                <span class="px-2 py-0.5 text-xs rounded-full bg-[#d4a373]/10 text-[#d4a373]">{{ $entity->tickets->count() }}</span>
            </div>
        </div>
        <div class="divide-y divide-[#e8e2d9]">
            @forelse($entity->tickets as $ticket)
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
                <p>Nenhum ticket associado a esta entidade.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
