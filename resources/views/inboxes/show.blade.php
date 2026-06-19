@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <!-- Header da Inbox -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#e8e2d9] overflow-hidden">
        <div class="bg-gradient-to-r from-[#faf8f5] to-white px-6 py-5 border-b border-[#e8e2d9]">
            <div class="flex justify-between items-start">
                <div class="flex items-center space-x-4">
                    <div class="w-14 h-14 bg-gradient-to-br from-[#d4a373] to-[#cc8b5c] rounded-xl flex items-center justify-center">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center space-x-2">
                            <h2 class="text-2xl font-semibold text-[#2c2418]">{{ $inbox->name }}</h2>
                            @if(!$inbox->is_active)
                                <span class="px-2 py-0.5 text-xs font-medium rounded-full bg-red-100 text-red-600">Inativo</span>
                            @else
                                <span class="px-2 py-0.5 text-xs font-medium rounded-full bg-[#8a9b6e]/10 text-[#8a9b6e]">Ativo</span>
                            @endif
                        </div>
                        @if($inbox->description)
                            <p class="text-[#6b5b4a] mt-1">{{ $inbox->description }}</p>
                        @endif
                    </div>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('inboxes.edit', $inbox) }}" class="px-3 py-1.5 border border-[#e8e2d9] text-[#8a9b6e] rounded-lg text-sm hover:bg-[#faf8f5] transition-colors">
                        Editar
                    </a>
                    <form method="POST" action="{{ route('inboxes.destroy', $inbox) }}" class="inline" onsubmit="return confirm('Tem certeza?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-1.5 border border-red-200 text-red-500 rounded-lg text-sm hover:bg-red-50 transition-colors">
                            Eliminar
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Estatísticas -->
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 px-6 py-4 bg-white">
            <div class="text-center">
                <p class="text-2xl font-bold text-[#2c2418]">{{ $inbox->operators->count() }}</p>
                <p class="text-xs text-[#6b5b4a] uppercase tracking-wide">Operadores</p>
            </div>
            <div class="text-center">
                <p class="text-2xl font-bold text-[#2c2418]">{{ $inbox->tickets->count() }}</p>
                <p class="text-xs text-[#6b5b4a] uppercase tracking-wide">Total Tickets</p>
            </div>
            <div class="text-center">
                <p class="text-2xl font-bold text-[#2c2418]">{{ $inbox->tickets->where('status_id', 1)->count() }}</p>
                <p class="text-xs text-[#6b5b4a] uppercase tracking-wide">Tickets Abertos</p>
            </div>
        </div>
    </div>

    <!-- Operadores -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#e8e2d9] overflow-hidden">
        <div class="px-6 py-4 border-b border-[#e8e2d9] bg-[#faf8f5]">
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5 text-[#d4a373]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
                <h3 class="font-semibold text-[#2c2418]">Operadores</h3>
                <span class="px-2 py-0.5 text-xs rounded-full bg-[#d4a373]/10 text-[#d4a373]">{{ $inbox->operators->count() }}</span>
            </div>
        </div>
        <div class="divide-y divide-[#e8e2d9]">
            @forelse($inbox->operators as $operator)
            <div class="px-6 py-4 hover:bg-[#faf8f5] transition-colors duration-150">
                <div class="flex justify-between items-center">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-[#d4a373] to-[#cc8b5c] rounded-full flex items-center justify-center text-white text-sm font-medium">
                            {{ substr($operator->name, 0, 1) }}
                        </div>
                        <div>
                            <p class="font-medium text-[#2c2418]">{{ $operator->name }}</p>
                            <p class="text-xs text-[#6b5b4a]">{{ $operator->email }}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <span class="text-xs text-[#6b5b4a]">{{ $operator->role->name }}</span>
                        <a href="{{ route('contacts.show', $operator) }}" class="text-[#d4a373] hover:text-[#cc8b5c] text-sm">Ver</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="px-6 py-12 text-center text-[#6b5b4a]">
                <p>Nenhum operador atribuído a esta inbox.</p>
                <a href="{{ route('inboxes.edit', $inbox) }}" class="text-sm text-[#d4a373] hover:text-[#cc8b5c] mt-2 inline-block">
                    Adicionar operadores
                </a>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Tickets -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#e8e2d9] overflow-hidden">
        <div class="px-6 py-4 border-b border-[#e8e2d9] bg-[#faf8f5]">
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5 text-[#d4a373]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                </svg>
                <h3 class="font-semibold text-[#2c2418]">Tickets</h3>
                <span class="px-2 py-0.5 text-xs rounded-full bg-[#d4a373]/10 text-[#d4a373]">{{ $inbox->tickets->count() }}</span>
            </div>
        </div>
        <div class="divide-y divide-[#e8e2d9]">
            @forelse($inbox->tickets as $ticket)
            <div class="px-6 py-4 hover:bg-[#faf8f5] transition-colors duration-150">
                <div class="flex justify-between items-center">
                    <div class="flex-1">
                        <div class="flex items-center space-x-2">
                            <p class="font-mono text-sm font-medium text-[#2c2418]">{{ $ticket->ticket_number }}</p>
                            <span class="px-2 py-0.5 text-xs rounded-full" style="background-color: {{ $ticket->status->color }}15; color: {{ $ticket->status->color }}">
                                {{ $ticket->status->name }}
                            </span>
                        </div>
                        <p class="text-sm text-[#2c2418] mt-1">{{ $ticket->subject }}</p>
                        <div class="flex items-center space-x-4 mt-1">
                            <p class="text-xs text-[#6b5b4a]">{{ $ticket->entity->name }}</p>
                            <p class="text-xs text-[#6b5b4a]">•</p>
                            <p class="text-xs text-[#6b5b4a]">{{ $ticket->type->name }}</p>
                            <p class="text-xs text-[#6b5b4a]">•</p>
                            <p class="text-xs text-[#6b5b4a]">{{ $ticket->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        @if($ticket->assignedOperator)
                            <span class="text-xs text-[#6b5b4a]">{{ $ticket->assignedOperator->name }}</span>
                        @endif
                        <a href="{{ route('tickets.show', $ticket) }}" class="text-[#d4a373] hover:text-[#cc8b5c] text-sm">Ver</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="px-6 py-12 text-center text-[#6b5b4a]">
                <p>Nenhum ticket nesta inbox.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
