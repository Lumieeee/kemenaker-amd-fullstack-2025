
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Data Hewan
            </h2>
            <a href="{{ route('pets.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-md text-sm font-medium hover:bg-blue-700">
                + Tambah Hewan
            </a>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode Hewan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Usia</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Berat</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pemilik</th>
                                <th class="relative px-6 py-3"><span class="sr-only">Aksi</span></th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($pets as $pet)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $pet->code }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $pet->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $pet->type }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $pet->age }} tahun</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $pet->weight }} kg</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $pet->owner->name ?? '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-900 text-right text-sm font-medium">
                                        <a href="{{ route('pets.show', $pet->id) }}" class="text-warning-600 hover:text-warning-900">Detail</a>
                                        <a href="{{ route('pets.edit', $pet->id) }}" class="text-indigo-600 hover:text-indigo-900 ml-4">Edit</a>
                                        <form class="inline-block" action="{{ route('pets.destroy', $pet->id) }}" method="POST" onsubmit="return confirm('Hapus data hewan?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 ml-4">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                                        Belum ada data hewan. <a href="{{ route('pets.create') }}" class="text-blue-600 hover:underline">Tambah baru</a>.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
