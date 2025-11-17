
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Hewan
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('pets.update', $pet->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="pet_data" class="form-label">Data Hewan</label>
                            <input type="text" name="pet_data" id="pet_data" class="form-control bg-gray-100 text-gray-900" value="{{ old('pet_data', $pet->name . ' ' . $pet->type . ' ' . $pet->age . 'Th ' . $pet->weight . 'kg') }}">
                            @error('pet_data')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="owner_id" class="form-label">Pemilik</label>
                            <select name="owner_id" id="owner_id" class="form-select bg-gray-100 text-gray-900">
                                <option value="">-- Pilih Pemilik --</option>
                                @foreach($owners as $owner)
                                    <option value="{{ $owner->id }}" {{ old('owner_id', $pet->owner_id) == $owner->id ? 'selected' : '' }}>
                                        {{ $owner->name }} ({{ $owner->phone }})
                                    </option>
                                @endforeach
                            </select>
                            @error('owner_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md text-sm font-medium hover:bg-blue-700">Simpan</button>
                        <a href="{{ route('pets.index') }}" class="px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
