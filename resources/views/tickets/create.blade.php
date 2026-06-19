@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <h2 class="text-2xl font-semibold text-[#2c2418] tracking-tight">Criar Novo Ticket</h2>
        <p class="text-sm text-[#6b5b4a] mt-1">Preencha os dados abaixo para abrir um novo pedido</p>
    </div>

    <form method="POST" action="{{ route('tickets.store') }}" class="bg-white rounded-2xl shadow-sm border border-[#e8e2d9] p-6 space-y-5">
        @csrf

        <!-- Assunto -->
        <div>
            <label class="block text-sm font-medium text-[#2c2418] mb-2">Assunto <span class="text-[#cc8b5c]">*</span></label>
            <input type="text" name="subject" required value="{{ old('subject') }}"
                   class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 transition-all duration-200"
                   placeholder="Digite o título do pedido">
            @error('subject') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Tipo e Inbox -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-[#2c2418] mb-2">Tipo <span class="text-[#cc8b5c]">*</span></label>
                <select name="type_id" required class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 text-[#2c2418]">
                    <option value="">Selecione o tipo...</option>
                    @foreach($types as $type)
                        <option value="{{ $type->id }}" {{ old('type_id') == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
                @error('type_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-[#2c2418] mb-2">Inbox <span class="text-[#cc8b5c]">*</span></label>
                <select name="inbox_id" required class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 text-[#2c2418]">
                    <option value="">Selecione o departamento...</option>
                    @foreach($inboxes as $inbox)
                        <option value="{{ $inbox->id }}" {{ old('inbox_id') == $inbox->id ? 'selected' : '' }}>
                            {{ $inbox->name }}
                        </option>
                    @endforeach
                </select>
                @error('inbox_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <!-- Entidade -->
        <div>
            <label class="block text-sm font-medium text-[#2c2418] mb-2">Entidade <span class="text-[#cc8b5c]">*</span></label>
            <select name="entity_id" required class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 text-[#2c2418]">
                <option value="">Selecione a entidade...</option>
                @foreach($entities as $entity)
                    <option value="{{ $entity->id }}" {{ old('entity_id') == $entity->id ? 'selected' : '' }}>
                        {{ $entity->name }} ({{ $entity->nif }})
                    </option>
                @endforeach
            </select>
            @error('entity_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- CC -->
        <div>
            <label class="block text-sm font-medium text-[#2c2418] mb-2">
                CC <span class="text-xs text-[#6b5b4a] font-normal">(Emails separados por vírgula)</span>
            </label>
            <input type="text" name="cc_emails" value="{{ old('cc_emails') }}"
                   class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 transition-all duration-200"
                   placeholder="exemplo@email.com, outro@email.com">
            @error('cc_emails') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Mensagem -->
        <div>
            <label class="block text-sm font-medium text-[#2c2418] mb-2">Mensagem <span class="text-[#cc8b5c]">*</span></label>
            <textarea name="message" rows="6" required
                      class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 transition-all duration-200"
                      placeholder="Descreva o seu pedido em detalhe...">{{ old('message') }}</textarea>
            @error('message') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Botões -->
        <div class="flex justify-end space-x-3 pt-4 border-t border-[#e8e2d9]">
            <a href="{{ route('tickets.index') }}" class="px-5 py-2.5 border border-[#e8e2d9] text-[#6b5b4a] rounded-xl hover:bg-[#faf8f5] transition-all duration-200 font-medium">
                Cancelar
            </a>
            <button type="submit" class="px-5 py-2.5 bg-[#d4a373] hover:bg-[#cc8b5c] text-white rounded-xl transition-all duration-200 font-medium shadow-sm hover:shadow-md flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>Criar Ticket</span>
            </button>
        </div>
    </form>
</div>
@endsection
