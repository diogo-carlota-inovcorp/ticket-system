@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-semibold text-[#2c2418] tracking-tight">Entidades</h2>
            <p class="text-sm text-[#6b5b4a] mt-1">Gestão de empresas e organizações</p>
        </div>
        <a href="{{ route('entities.create') }}" class="bg-[#d4a373] hover:bg-[#cc8b5c] text-white font-medium py-2.5 px-5 rounded-xl transition-all duration-200 shadow-sm hover:shadow-md flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span>Nova Entidade</span>
        </a>
    </div>

    <!-- Lista de Entidades -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#e8e2d9] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#e8e2d9]">
                <thead class="bg-[#faf8f5]">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-[#6b5b4a] uppercase tracking-wider">NIF</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-[#6b5b4a] uppercase tracking-wider">Nome</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-[#6b5b4a] uppercase tracking-wider">Email</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-[#6b5b4a] uppercase tracking-wider">Telefone</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-[#6b5b4a] uppercase tracking-wider">Contactos</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-[#6b5b4a] uppercase tracking-wider">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e8e2d9]">
                    @forelse($entities as $entity)
                    <tr class="hover:bg-[#faf8f5] transition-colors duration-150">
                        <td class="px-6 py-4 text-sm text-[#2c2418] font-mono">{{ $entity->nif }}</td>
                        <td class="px-6 py-4 text-sm font-medium text-[#2c2418]">{{ $entity->name }}</td>
                        <td class="px-6 py-4 text-sm text-[#6b5b4a]">{{ $entity->email }}</td>
                        <td class="px-6 py-4 text-sm text-[#6b5b4a]">{{ $entity->phone ?? '—' }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 text-xs font-medium rounded-full bg-[#d4a373]/10 text-[#d4a373]">
                                {{ $entity->contacts->count() }} contacto(s)
                            </span>
                        </td>
                        <td class="px-6 py-4 space-x-2">
                            <a href="{{ route('entities.show', $entity) }}" class="text-[#d4a373] hover:text-[#cc8b5c] font-medium">Ver</a>
                            <a href="{{ route('entities.edit', $entity) }}" class="text-[#8a9b6e] hover:text-[#6b7f55] font-medium">Editar</a>
                            <form method="POST" action="{{ route('entities.destroy', $entity) }}" class="inline" onsubmit="return confirm('Tem certeza que deseja eliminar esta entidade?')">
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
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                                <p>Nenhuma entidade encontrada.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-[#e8e2d9] bg-[#faf8f5]">
            {{ $entities->links() }}
        </div>
    </div>
</div>
@endsection
