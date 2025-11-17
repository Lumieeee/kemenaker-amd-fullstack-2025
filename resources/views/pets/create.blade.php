
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Tambah Hewan') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('pets.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="pet_data" class="form-label">Data Hewan</label>
                            <input type="text" name="pet_data" id="pet_data" class="form-control bg-gray-100 text-gray-900"
                                placeholder="Contoh: Milo Kucing 2Th 4.5kg" value="{{ old('pet_data') }}">
                            @error('pet_data')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="owner_id" class="form-label">Pemilik</label>
                            <select name="owner_id" id="owner_id" class="form-select bg-gray-100 text-gray-900">
                                <option value="">-- Pilih Pemilik --</option>
                                @foreach ($owners as $owner)
                                    <option value="{{ $owner->id }}" {{ old('owner_id') == $owner->id ? 'selected' : '' }}>
                                        {{ $owner->name }} ({{ $owner->phone_number }})
                                    </option>
                                @endforeach
                            </select>
                            @error('owner_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md text-sm font-medium hover:bg-blue-700">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
