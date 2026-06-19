@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <h2 class="text-2xl font-semibold text-[#2c2418] tracking-tight">Nova Inbox</h2>
        <p class="text-sm text-[#6b5b4a] mt-1">Crie um novo departamento ou área</p>
    </div>

    <form method="POST" action="{{ route('inboxes.store') }}" class="bg-white rounded-2xl shadow-sm border border-[#e8e2d9] p-6 space-y-5">
        @csrf

        <!-- Nome -->
        <div>
            <label class="block text-sm font-medium text-[#2c2418] mb-2">Nome <span class="text-[#cc8b5c]">*</span></label>
            <input type="text" name="name" required value="{{ old('name') }}"
                   class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 transition-all duration-200"
                   placeholder="Ex: Comercial, Suporte Técnico, RH">
            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Descrição -->
        <div>
            <label class="block text-sm font-medium text-[#2c2418] mb-2">Descrição</label>
            <textarea name="description" rows="3"
                      class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 transition-all duration-200"
                      placeholder="Descreva a função deste departamento...">{{ old('description') }}</textarea>
            @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Status -->
        <div>
            <label class="flex items-center space-x-2 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" checked class="rounded border-[#e8e2d9] text-[#d4a373] focus:ring-[#d4a373]/20">
                <span class="text-sm text-[#2c2418]">Ativo</span>
            </label>
            <p class="text-xs text-[#6b5b4a] mt-1 ml-6">Inboxes inativas não aparecem na lista de seleção</p>
        </div>

        <!-- Operadores -->
        <div>
            <label class="block text-sm font-medium text-[#2c2418] mb-2">Operadores</label>
            <div class="border border-[#e8e2d9] rounded-xl overflow-hidden">
                <div class="max-h-48 overflow-y-auto divide-y divide-[#e8e2d9]">
                    @forelse($operators as $operator)
                    <label class="flex items-center px-4 py-2 hover:bg-[#faf8f5] cursor-pointer transition-colors">
                        <input type="checkbox" name="operators[]" value="{{ $operator->id }}"
                               class="rounded border-[#e8e2d9] text-[#d4a373] focus:ring-[#d4a373]/20 mr-3">
                        <div class="flex-1">
                            <p class="text-sm font-medium text-[#2c2418]">{{ $operator->name }}</p>
                            <p class="text-xs text-[#6b5b4a]">{{ $operator->email }}</p>
                        </div>
                    </label>
                    @empty
                    <div class="px-4 py-8 text-center text-[#6b5b4a]">
                        <p>Nenhum operador disponível.</p>
                        <a href="{{ route('contacts.create') }}" class="text-xs text-[#d4a373] hover:text-[#cc8b5c] mt-1 inline-block">
                            Criar operador primeiro
                        </a>
                    </div>
                    @endforelse
                </div>
            </div>
            <p class="text-xs text-[#6b5b4a] mt-2">Selecione os operadores que terão acesso a esta inbox</p>
        </div>

        <div class="flex justify-end space-x-3 pt-4 border-t border-[#e8e2d9]">
            <a href="{{ route('inboxes.index') }}" class="px-5 py-2.5 border border-[#e8e2d9] text-[#6b5b4a] rounded-xl hover:bg-[#faf8f5] transition-all duration-200 font-medium">
                Cancelar
            </a>
            <button type="submit" class="px-5 py-2.5 bg-[#d4a373] hover:bg-[#cc8b5c] text-white rounded-xl transition-all duration-200 font-medium shadow-sm hover:shadow-md flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                <span>Criar Inbox</span>
            </button>
        </div>
    </form>
</div>
@endsection
