
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Daftar Pemeriksaan Hewan
            </h2>
            <a href="{{ route('checkups.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-md text-sm font-medium hover:bg-blue-700">
                + Tambah Pemeriksaan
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
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hewan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pemilik</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis Perawatan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Catatan</th>
                                <th class="relative px-6 py-3"><span class="sr-only">Aksi</span></th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($checkups as $checkup)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $checkup->checkup_date }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $checkup->pet->name }} ({{ $checkup->pet->type }})</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $checkup->pet->owner->name ?? '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $checkup->treatment->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $checkup->notes }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-900 text-right text-sm font-medium">
                                            <a href="{{ route('checkups.show', $checkup->id) }}" class="text-warning-600 hover:text-warning-900">Detail</a>
                                            <a href="{{ route('checkups.edit', $checkup->id) }}" class="text-indigo-600 hover:text-indigo-900 ml-4">Edit</a>
                                            <form action="{{ route('checkups.destroy', $checkup->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 ml-4" onclick="return confirm('Yakin ingin menghapus?')">Delete</button>
                                            </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                                        Belum ada data pemeriksaan. <a href="{{ route('checkups.create') }}" class="text-blue-600 hover:underline">Tambah baru</a>.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-6">
                    {{ $checkups->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
