@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-semibold text-[#2c2418] tracking-tight">Inboxes</h2>
            <p class="text-sm text-[#6b5b4a] mt-1">Departamentos e áreas da organização</p>
        </div>
        <a href="{{ route('inboxes.create') }}" class="bg-[#d4a373] hover:bg-[#cc8b5c] text-white font-medium py-2.5 px-5 rounded-xl transition-all duration-200 shadow-sm hover:shadow-md flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span>Nova Inbox</span>
        </a>
    </div>

    <!-- Lista de Inboxes como Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($inboxes as $inbox)
        <div class="bg-white rounded-2xl shadow-sm border border-[#e8e2d9] hover:shadow-md transition-all duration-200 overflow-hidden">
            <!-- Cabeçalho do Card -->
            <div class="p-5 border-b border-[#e8e2d9] bg-gradient-to-r from-[#faf8f5] to-white">
                <div class="flex justify-between items-start">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-[#d4a373] to-[#cc8b5c] rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-[#2c2418]">{{ $inbox->name }}</h3>
                            @if(!$inbox->is_active)
                                <span class="text-xs text-red-500">Inativo</span>
                            @endif
                        </div>
                    </div>
                    <div class="flex space-x-1">
                        <a href="{{ route('inboxes.show', $inbox) }}" class="p-1.5 text-[#6b5b4a] hover:text-[#d4a373] transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </a>
                        <a href="{{ route('inboxes.edit', $inbox) }}" class="p-1.5 text-[#6b5b4a] hover:text-[#8a9b6e] transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </a>
                        <form method="POST" action="{{ route('inboxes.destroy', $inbox) }}" class="inline" onsubmit="return confirm('Tem certeza que deseja eliminar esta inbox?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1.5 text-[#6b5b4a] hover:text-red-500 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
                @if($inbox->description)
                    <p class="text-sm text-[#6b5b4a] mt-3 line-clamp-2">{{ $inbox->description }}</p>
                @endif
            </div>

            <!-- Corpo do Card - Operadores -->
            <div class="p-5">
                <div class="flex items-center justify-between mb-3">
                    <p class="text-xs font-medium text-[#6b5b4a] uppercase tracking-wide">Operadores</p>
                    <span class="text-xs text-[#6b5b4a]">{{ $inbox->operators->count() }}</span>
                </div>
                <div class="flex flex-wrap gap-2">
                    @forelse($inbox->operators as $operator)
                        <span class="px-2.5 py-1 text-xs font-medium rounded-full bg-[#faf8f5] text-[#2c2418] border border-[#e8e2d9]">
                            {{ $operator->name }}
                        </span>
                    @empty
                        <span class="text-xs text-[#6b5b4a] italic">Nenhum operador atribuído</span>
                    @endforelse
                </div>
            </div>

            <!-- Footer do Card -->
            <div class="px-5 py-3 bg-[#faf8f5] border-t border-[#e8e2d9] flex justify-between items-center">
                <div class="flex items-center space-x-1 text-xs text-[#6b5b4a]">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span>Criado em {{ $inbox->created_at->format('d/m/Y') }}</span>
                </div>
                <div class="flex items-center space-x-1">
                    <div class="w-1.5 h-1.5 rounded-full {{ $inbox->is_active ? 'bg-[#8a9b6e]' : 'bg-red-400' }}"></div>
                    <span class="text-xs">{{ $inbox->is_active ? 'Ativo' : 'Inativo' }}</span>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full">
            <div class="bg-white rounded-2xl shadow-sm border border-[#e8e2d9] p-12 text-center">
                <div class="flex flex-col items-center space-y-3">
                    <svg class="w-16 h-16 text-[#e8e2d9]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <p class="text-[#6b5b4a]">Nenhuma inbox encontrada.</p>
                    <a href="{{ route('inboxes.create') }}" class="mt-2 text-[#d4a373] hover:text-[#cc8b5c]">Criar primeira inbox</a>
                </div>
            </div>
        </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $inboxes->links() }}
    </div>
</div>
@endsection
