@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <h2 class="text-2xl font-semibold text-[#2c2418] tracking-tight">Editar Entidade</h2>
        <p class="text-sm text-[#6b5b4a] mt-1">Atualize os dados da empresa ou organização</p>
    </div>

    <form method="POST" action="{{ route('entities.update', $entity) }}" class="bg-white rounded-2xl shadow-sm border border-[#e8e2d9] p-6 space-y-5">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-[#2c2418] mb-2">NIF <span class="text-[#cc8b5c]">*</span></label>
                <input type="text" name="nif" required value="{{ old('nif', $entity->nif) }}"
                       class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 transition-all duration-200 font-mono">
                @error('nif') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-[#2c2418] mb-2">Nome <span class="text-[#cc8b5c]">*</span></label>
                <input type="text" name="name" required value="{{ old('name', $entity->name) }}"
                       class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 transition-all duration-200">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-[#2c2418] mb-2">Email <span class="text-[#cc8b5c]">*</span></label>
            <input type="email" name="email" required value="{{ old('email', $entity->email) }}"
                   class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 transition-all duration-200">
            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-[#2c2418] mb-2">Telefone</label>
                <input type="text" name="phone" value="{{ old('phone', $entity->phone) }}"
                       class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 transition-all duration-200">
            </div>

            <div>
                <label class="block text-sm font-medium text-[#2c2418] mb-2">Telemóvel</label>
                <input type="text" name="mobile" value="{{ old('mobile', $entity->mobile) }}"
                       class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 transition-all duration-200">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-[#2c2418] mb-2">Website</label>
            <input type="url" name="website" value="{{ old('website', $entity->website) }}"
                   class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 transition-all duration-200">
            @error('website') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-[#2c2418] mb-2">Notas Internas</label>
            <textarea name="internal_notes" rows="4"
                      class="w-full rounded-xl border-[#e8e2d9] focus:border-[#d4a373] focus:ring-[#d4a373]/20 transition-all duration-200">{{ old('internal_notes', $entity->internal_notes) }}</textarea>
        </div>

        <div class="flex justify-end space-x-3 pt-4 border-t border-[#e8e2d9]">
            <a href="{{ route('entities.index') }}" class="px-5 py-2.5 border border-[#e8e2d9] text-[#6b5b4a] rounded-xl hover:bg-[#faf8f5] transition-all duration-200 font-medium">
                Cancelar
            </a>
            <button type="submit" class="px-5 py-2.5 bg-[#d4a373] hover:bg-[#cc8b5c] text-white rounded-xl transition-all duration-200 font-medium shadow-sm hover:shadow-md flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                <span>Atualizar Entidade</span>
            </button>
        </div>
    </form>
</div>
@endsection
