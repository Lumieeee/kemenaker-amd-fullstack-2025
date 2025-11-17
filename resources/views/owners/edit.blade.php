
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Pemilik: {{ $owner->name }}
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
                    <form method="POST" action="{{ route('owners.update', $owner->id) }}">
                        @csrf
                        @method('PUT')
                        <div>
                            <label for="name" class="block font-medium text-sm text-gray-700">Nama</label>
                            <input type="text" name="name" id="name"
                                   value="{{ old('name', $owner->name) }}"
                                   class="block mt-1 w-full rounded-md shadow-sm border-gray-300 bg-gray-100 text-gray-900 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                        <div class="mt-4">
                            <label for="phone_number" class="block font-medium text-sm text-gray-700">Nomor Telepon</label>
                            <input type="text" name="phone_number" id="phone_number"
                                   value="{{ old('phone_number', $owner->phone_number) }}"
                                   class="block mt-1 w-full rounded-md shadow-sm border-gray-300 bg-gray-100 text-gray-900 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                        <div class="mt-4">
                            <label for="address" class="block font-medium text-sm text-gray-700">Alamat</label>
                            <textarea name="address" id="address" rows="3"
                                      class="block mt-1 w-full rounded-md shadow-sm border-gray-300 bg-gray-100 text-gray-900 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">{{ old('address', $owner->address) }}</textarea>
                        </div>
                        <div class="block mt-4">
                            <label for="phone_verified" class="inline-flex items-center">
                                <input type="checkbox" name="phone_verified" id="phone_verified" value="1"
                                       @if(old('phone_verified', $owner->phone_verified_at)) checked @endif
                                       class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <span class="ml-2 text-sm text-gray-600">Nomor Telepon Terverifikasi</span>
                            </label>
                        </div>
                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('owners.index') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">
                                Batal
                            </a>
                            <button type="submit" class="px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                                Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
