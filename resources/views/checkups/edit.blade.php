<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Pemeriksaan Hewan
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if ($errors->any())
                        <div class="mb-4 rounded-md bg-red-50 p-4">
                            <ul class="list-disc list-inside text-sm text-red-600">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form method="POST" action="{{ route('checkups.update', $checkup->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label for="pet_id" class="block font-medium text-sm text-gray-700">Hewan</label>
                            <select name="pet_id" id="pet_id" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                                <option value="">-- Pilih Hewan --</option>
                                @foreach ($pets as $pet)
                                    <option value="{{ $pet->id }}" {{ old('pet_id', $checkup->pet_id) == $pet->id ? 'selected' : '' }}>
                                        {{ $pet->name }} ({{ $pet->type }}) - {{ $pet->owner->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="treatment_id" class="block font-medium text-sm text-gray-700">Jenis Perawatan</label>
                            <select name="treatment_id" id="treatment_id" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                                <option value="">-- Pilih Perawatan --</option>
                                @foreach ($treatments as $treatment)
                                    <option value="{{ $treatment->id }}" {{ old('treatment_id', $checkup->treatment_id) == $treatment->id ? 'selected' : '' }}>
                                        {{ $treatment->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="checkup_date" class="block font-medium text-sm text-gray-700">Tanggal Pemeriksaan</label>
                            <input type="date" name="checkup_date" id="checkup_date" value="{{ old('checkup_date', $checkup->checkup_date) }}" required class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                        <div class="mb-4">
                            <label for="notes" class="block font-medium text-sm text-gray-700">Catatan</label>
                            <textarea name="notes" id="notes" rows="3" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">{{ old('notes', $checkup->notes) }}</textarea>
                        </div>
                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('checkups.index') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">Batal</a>
                                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md text-sm font-medium hover:bg-blue-700">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
