@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-semibold text-[#2c2418] tracking-tight">Contactos</h2>
            <p class="text-sm text-[#6b5b4a] mt-1">Gestão de utilizadores e operadores</p>
        </div>
        <a href="{{ route('contacts.create') }}" class="bg-[#d4a373] hover:bg-[#cc8b5c] text-white font-medium py-2.5 px-5 rounded-xl transition-all duration-200 shadow-sm hover:shadow-md flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span>Novo Contacto</span>
        </a>
    </div>

    <!-- Lista de Contactos -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#e8e2d9] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#e8e2d9]">
                <thead class="bg-[#faf8f5]">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-[#6b5b4a] uppercase tracking-wider">Nome</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-[#6b5b4a] uppercase tracking-wider">Email</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-[#6b5b4a] uppercase tracking-wider">Função</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-[#6b5b4a] uppercase tracking-wider">Tipo</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-[#6b5b4a] uppercase tracking-wider">Entidades</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-[#6b5b4a] uppercase tracking-wider">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e8e2d9]">
                    @forelse($contacts as $contact)
                    <tr class="hover:bg-[#faf8f5] transition-colors duration-150">
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-gradient-to-br from-[#d4a373] to-[#cc8b5c] rounded-full flex items-center justify-center text-white text-sm font-medium">
                                    {{ substr($contact->name, 0, 1) }}
                                </div>
                                <span class="text-sm font-medium text-[#2c2418]">{{ $contact->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-[#6b5b4a]">{{ $contact->email }}</td>
                        <td class="px-6 py-4 text-sm text-[#2c2418]">{{ $contact->role->name }}</td>
                        <td class="px-6 py-4">
                            @if($contact->is_operator)
                                <span class="px-2.5 py-1 text-xs font-medium rounded-full bg-[#8a9b6e]/10 text-[#8a9b6e]">Operador</span>
                            @else
                                <span class="px-2.5 py-1 text-xs font-medium rounded-full bg-[#d4a373]/10 text-[#d4a373]">Cliente</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-[#6b5b4a]">
                            {{ $contact->entities->pluck('name')->implode(', ') ?: '—' }}
                        </td>
                        <td class="px-6 py-4 space-x-2">
                            <a href="{{ route('contacts.show', $contact) }}" class="text-[#d4a373] hover:text-[#cc8b5c] font-medium">Ver</a>
                            <a href="{{ route('contacts.edit', $contact) }}" class="text-[#8a9b6e] hover:text-[#6b7f55] font-medium">Editar</a>
                            <form method="POST" action="{{ route('contacts.destroy', $contact) }}" class="inline" onsubmit="return confirm('Tem certeza que deseja eliminar este contacto?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[#cc8b5c] hover:text-[#b07d5e] font-medium">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-[#6b5b4a]">
                            <div class="flex flex-col items-center space-y-2">
                                <svg class="w-12 h-12 text-[#e8e2d9]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                <p>Nenhum contacto encontrado.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-[#e8e2d9] bg-[#faf8f5]">
            {{ $contacts->links() }}
        </div>
    </div>
</div>
@endsection
