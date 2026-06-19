@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <h2 class="text-2xl font-semibold text-[#2c2418] tracking-tight">Editar Contacto</h2>
        <p class="text-sm text-[#6b5b4a] mt-1">Atualize os dados do utilizador</p>
    </div>

    <form method="POST" action="{{ route('contacts.update', $contact) }}" class="bg-white rounded-2xl shadow-sm border border-[#e8e2d9] p-6 space-y-5">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-[#2c2418] mb-2">Nome <span class="text-[#cc8b5c]">*</span></label>
                <input type="text" name="name" required value="{{ old('name', $contact->name) }}"
                       class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 transition-all duration-200">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-[#2c2418] mb-2">Email <span class="text-[#cc8b5c]">*</span></label>
                <input type="email" name="email" required value="{{ old('email', $contact->email) }}"
                       class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 transition-all duration-200">
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-[#2c2418] mb-2">Password</label>
                <input type="password" name="password"
                       class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 transition-all duration-200"
                       placeholder="Deixar em branco para manter a mesma">
            </div>

            <div>
                <label class="block text-sm font-medium text-[#2c2418] mb-2">Função <span class="text-[#cc8b5c]">*</span></label>
                <select name="role_id" required class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 transition-all duration-200">
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ old('role_id', $contact->role_id) == $role->id ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-[#2c2418] mb-2">Telefone</label>
                <input type="text" name="phone" value="{{ old('phone', $contact->phone) }}"
                       class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 transition-all duration-200">
            </div>

            <div>
                <label class="block text-sm font-medium text-[#2c2418] mb-2">Telemóvel</label>
                <input type="text" name="mobile" value="{{ old('mobile', $contact->mobile) }}"
                       class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 transition-all duration-200">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-[#2c2418] mb-2">Tipo de Utilizador</label>
            <div class="flex space-x-4">
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="radio" name="is_operator" value="0" {{ old('is_operator', $contact->is_operator ? 1 : 0) == 0 ? 'checked' : '' }} class="text-[#d4a373] focus:ring-[#d4a373]/20">
                    <span class="text-sm text-[#2c2418]">Cliente</span>
                </label>
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="radio" name="is_operator" value="1" {{ old('is_operator', $contact->is_operator ? 1 : 0) == 1 ? 'checked' : '' }} class="text-[#d4a373] focus:ring-[#d4a373]/20">
                    <span class="text-sm text-[#2c2418]">Operador</span>
                </label>
            </div>
        </div>

        <div id="entitiesSection" class="{{ $contact->is_operator ? 'hidden' : '' }}">
            <label class="block text-sm font-medium text-[#2c2418] mb-2">Entidades</label>
            <select name="entities[]" multiple class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 transition-all duration-200" size="4">
                @foreach($entities as $entity)
                    <option value="{{ $entity->id }}" {{ $contact->entities->contains($entity->id) ? 'selected' : '' }}>
                        {{ $entity->name }} ({{ $entity->nif }})
                    </option>
                @endforeach
            </select>
        </div>

        <div id="inboxesSection" class="{{ !$contact->is_operator ? 'hidden' : '' }}">
            <label class="block text-sm font-medium text-[#2c2418] mb-2">Inboxes</label>
            <select name="inboxes[]" multiple class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 transition-all duration-200" size="4">
                @foreach($inboxes as $inbox)
                    <option value="{{ $inbox->id }}" {{ $contact->inboxes->contains($inbox->id) ? 'selected' : '' }}>
                        {{ $inbox->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-[#2c2418] mb-2">Notas Internas</label>
            <textarea name="internal_notes" rows="3"
                      class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 transition-all duration-200">{{ old('internal_notes', $contact->internal_notes) }}</textarea>
        </div>

        <div class="flex justify-end space-x-3 pt-4 border-t border-[#e8e2d9]">
            <a href="{{ route('contacts.index') }}" class="px-5 py-2.5 border border-[#e8e2d9] text-[#6b5b4a] rounded-xl hover:bg-[#faf8f5] transition-all duration-200 font-medium">
                Cancelar
            </a>
            <button type="submit" class="px-5 py-2.5 bg-[#d4a373] hover:bg-[#cc8b5c] text-white rounded-xl transition-all duration-200 font-medium shadow-sm hover:shadow-md flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                <span>Atualizar Contacto</span>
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
