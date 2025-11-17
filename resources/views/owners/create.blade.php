{{-- Simpan sebagai: resources/views/owners/create.blade.php --}}


<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Tambah Pemilik Baru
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
                    <form method="POST" action="{{ route('owners.store') }}">
                        @csrf
                        <div>
                            <label for="name" class="block font-medium text-sm text-gray-700">Nama</label>
                            <input type="text" name="name" id="name"
                                   value="{{ old('name') }}"
                                   placeholder="Masukkan nama lengkap pemilik"
                                   required
                                   class="block mt-1 w-full rounded-md shadow-sm border-gray-300 bg-gray-100 text-gray-900 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                        <div class="mt-4">
                            <label for="phone_number" class="block font-medium text-sm text-gray-700">Nomor Telepon</label>
                            <input type="text" name="phone_number" id="phone_number"
                                   value="{{ old('phone_number') }}"
                                   placeholder="Contoh: 08123456789"
                                   required
                                   class="block mt-1 w-full rounded-md shadow-sm border-gray-300 bg-gray-100 text-gray-900 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                        <div class="mt-4">
                            <label for="address" class="block font-medium text-sm text-gray-700">Alamat</label>
                            <textarea name="address" id="address" rows="3"
                                      placeholder="Masukkan alamat lengkap pemilik"
                                      class="block mt-1 w-full rounded-md shadow-sm border-gray-300 bg-gray-100 text-gray-900 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">{{ old('address') }}</textarea>
                        </div>
                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('owners.index') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">
                                Batal
                            </a>
                            <button type="submit" class="px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
