<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Detail Jenis Perawatan
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="mb-4">
                        <strong>Nama Perawatan:</strong> {{ $treatment->name }}
                    </div>
                    <div class="mb-4">
                        <strong>Deskripsi:</strong> {{ $treatment->description }}
                    </div>
                    <div class="mb-4">
                        <strong>Harga:</strong> Rp {{ number_format($treatment->price, 2, ',', '.') }}
                    </div>
                    <div class="flex items-center justify-end mt-6">
                        <a href="{{ route('treatments.edit', $treatment->id) }}" class="px-4 py-2 bg-yellow-500 text-white rounded-md text-sm font-medium hover:bg-yellow-600 mr-2">Edit</a>
                        <a href="{{ route('treatments.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md text-sm font-medium hover:bg-gray-700">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
