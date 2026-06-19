@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <h2 class="text-2xl font-semibold text-[#2c2418] tracking-tight">Novo Contacto</h2>
        <p class="text-sm text-[#6b5b4a] mt-1">Adicione um novo utilizador ao sistema</p>
    </div>

    <form method="POST" action="{{ route('contacts.store') }}" class="bg-white rounded-2xl shadow-sm border border-[#e8e2d9] p-6 space-y-5">
        @csrf

        <!-- Nome e Email -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-[#2c2418] mb-2">Nome <span class="text-[#cc8b5c]">*</span></label>
                <input type="text" name="name" required value="{{ old('name') }}"
                       class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 transition-all duration-200"
                       placeholder="Nome completo">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-[#2c2418] mb-2">Email <span class="text-[#cc8b5c]">*</span></label>
                <input type="email" name="email" required value="{{ old('email') }}"
                       class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 transition-all duration-200"
                       placeholder="exemplo@email.com">
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <!-- Password e Função -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-[#2c2418] mb-2">Password <span class="text-[#cc8b5c]">*</span></label>
                <input type="password" name="password" required
                       class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 transition-all duration-200"
                       placeholder="••••••••">
                @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-[#2c2418] mb-2">Função <span class="text-[#cc8b5c]">*</span></label>
                <select name="role_id" required class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 transition-all duration-200">
                    <option value="">Selecione...</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                    @endforeach
                </select>
                @error('role_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <!-- Telefone e Telemóvel -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-[#2c2418] mb-2">Telefone</label>
                <input type="text" name="phone" value="{{ old('phone') }}"
                       class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 transition-all duration-200"
                       placeholder="21 123 4567">
            </div>

            <div>
                <label class="block text-sm font-medium text-[#2c2418] mb-2">Telemóvel</label>
                <input type="text" name="mobile" value="{{ old('mobile') }}"
                       class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 transition-all duration-200"
                       placeholder="91 234 5678">
            </div>
        </div>

        <!-- Tipo de Utilizador -->
        <div>
            <label class="block text-sm font-medium text-[#2c2418] mb-2">Tipo de Utilizador</label>
            <div class="flex space-x-4">
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="radio" name="is_operator" value="0" {{ old('is_operator', 0) == 0 ? 'checked' : '' }} class="text-[#d4a373] focus:ring-[#d4a373]/20">
                    <span class="text-sm text-[#2c2418]">Cliente</span>
                </label>
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="radio" name="is_operator" value="1" {{ old('is_operator') == 1 ? 'checked' : '' }} class="text-[#d4a373] focus:ring-[#d4a373]/20">
                    <span class="text-sm text-[#2c2418]">Operador</span>
                </label>
            </div>
        </div>

        <!-- Entidades (Cliente) -->
        <div id="entitiesSection" class="{{ old('is_operator', 0) == 1 ? 'hidden' : '' }}">
            <label class="block text-sm font-medium text-[#2c2418] mb-2">Entidades</label>
            <select name="entities[]" multiple class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 transition-all duration-200" size="4">
                @foreach($entities as $entity)
                    <option value="{{ $entity->id }}" {{ in_array($entity->id, old('entities', [])) ? 'selected' : '' }}>
                        {{ $entity->name }} ({{ $entity->nif }})
                    </option>
                @endforeach
            </select>
            <p class="text-xs text-[#6b5b4a] mt-1">Ctrl + clique para selecionar múltiplas entidades</p>
        </div>

        <!-- Inboxes (Operador) -->
        <div id="inboxesSection" class="{{ old('is_operator', 0) != 1 ? 'hidden' : '' }}">
            <label class="block text-sm font-medium text-[#2c2418] mb-2">Inboxes</label>
            <select name="inboxes[]" multiple class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 transition-all duration-200" size="4">
                @foreach($inboxes as $inbox)
                    <option value="{{ $inbox->id }}" {{ in_array($inbox->id, old('inboxes', [])) ? 'selected' : '' }}>
                        {{ $inbox->name }}
                    </option>
                @endforeach
            </select>
            <p class="text-xs text-[#6b5b4a] mt-1">Ctrl + clique para selecionar múltiplas inboxes</p>
        </div>

        <!-- Notas Internas -->
        <div>
            <label class="block text-sm font-medium text-[#2c2418] mb-2">Notas Internas</label>
            <textarea name="internal_notes" rows="3"
                      class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 transition-all duration-200"
                      placeholder="Informações internas...">{{ old('internal_notes') }}</textarea>
        </div>

        <div class="flex justify-end space-x-3 pt-4 border-t border-[#e8e2d9]">
            <a href="{{ route('contacts.index') }}" class="px-5 py-2.5 border border-[#e8e2d9] text-[#6b5b4a] rounded-xl hover:bg-[#faf8f5] transition-all duration-200 font-medium">
                Cancelar
            </a>
            <button type="submit" class="px-5 py-2.5 bg-[#d4a373] hover:bg-[#cc8b5c] text-white rounded-xl transition-all duration-200 font-medium shadow-sm hover:shadow-md flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                <span>Criar Contacto</span>
            </button>
        </div>
    </form>
</div>

<script>
    document.querySelectorAll('input[name="is_operator"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const entitiesSection = document.getElementById('entitiesSection');
            const inboxesSection = document.getElementById('inboxesSection');
            if (this.value === '1') {
                entitiesSection.classList.add('hidden');
                inboxesSection.classList.remove('hidden');
            } else {
                entitiesSection.classList.remove('hidden');
                inboxesSection.classList.add('hidden');
            }
        });
    });
</script>
@endsection
