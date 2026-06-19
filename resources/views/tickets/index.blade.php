@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-semibold text-[#2c2418] tracking-tight">Tickets</h2>
            <p class="text-sm text-[#6b5b4a] mt-1">Gestão de pedidos e comunicações</p>
        </div>
        <a href="{{ route('tickets.create') }}" class="bg-[#d4a373] hover:bg-[#cc8b5c] text-white font-medium py-2.5 px-5 rounded-xl transition-all duration-200 shadow-sm hover:shadow-md flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span>Novo Ticket</span>
        </a>
    </div>

    <!-- Filtros -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#e8e2d9] p-5">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <input type="text" name="search" placeholder="Pesquisar..." value="{{ request('search') }}" class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20">
            <select name="inbox_id" class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 text-[#2c2418]">
                <option value="">Todas Inboxes</option>
                @foreach($inboxes as $inbox)
                    <option value="{{ $inbox->id }}" {{ request('inbox_id') == $inbox->id ? 'selected' : '' }}>{{ $inbox->name }}</option>
                @endforeach
            </select>
            <select name="status_id" class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20">
                <option value="">Todos Estados</option>
                @foreach($statuses as $status)
                    <option value="{{ $status->id }}" {{ request('status_id') == $status->id ? 'selected' : '' }}>{{ $status->name }}</option>
                @endforeach
            </select>
            <select name="type_id" class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20">
                <option value="">Todos Tipos</option>
                @foreach($types as $type)
                    <option value="{{ $type->id }}" {{ request('type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-[#f5f3ef] hover:bg-[#e8e2d9] text-[#2c2418] font-medium py-2.5 px-4 rounded-xl transition-all duration-200">
                Filtrar
            </button>
        </form>
    </div>

    <!-- Tabela de Tickets -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#e8e2d9] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#e8e2d9]">
                <thead class="bg-[#faf8f5]">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-[#6b5b4a] uppercase tracking-wider">Ticket</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-[#6b5b4a] uppercase tracking-wider">Assunto</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-[#6b5b4a] uppercase tracking-wider">Inbox</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-[#6b5b4a] uppercase tracking-wider">Estado</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-[#6b5b4a] uppercase tracking-wider">Data</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-[#6b5b4a] uppercase tracking-wider">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e8e2d9]">
                    @forelse($tickets as $ticket)
                    <tr class="hover:bg-[#faf8f5] transition-colors duration-150">
                        <td class="px-6 py-4 text-sm font-medium text-[#2c2418]">{{ $ticket->ticket_number }}</td>
                        <td class="px-6 py-4 text-sm text-[#2c2418]">{{ $ticket->subject }}</td>
                        <td class="px-6 py-4 text-sm text-[#6b5b4a]">{{ $ticket->inbox->name }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 text-xs font-medium rounded-full" style="background-color: {{ $ticket->status->color }}15; color: {{ $ticket->status->color }}">
                                {{ $ticket->status->name }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-[#6b5b4a]">{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ route('tickets.show', $ticket) }}" class="text-[#d4a373] hover:text-[#cc8b5c] font-medium">Ver</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-[#6b5b4a]">Nenhum ticket encontrado.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-[#e8e2d9] bg-[#faf8f5]">
            {{ $tickets->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
