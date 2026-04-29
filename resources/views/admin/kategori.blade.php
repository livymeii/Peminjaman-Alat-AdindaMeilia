<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kelola Kategori
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif

            {{-- FORM TAMBAH --}}
            <div class="bg-white shadow-sm rounded-xl p-6">
                <h3 class="text-sm font-semibold text-gray-400 uppercase mb-4 border-b pb-2">
                   ➕ Tambah Kategori
                </h3>

<form action="{{ route('admin.kategori.store') }}" method="POST" class="flex items-center gap-3">
    @csrf

    <input type="text" name="nama_kategori" placeholder="Nama kategori baru..." required
        class="w-full max-w-xl h-10 px-4 rounded-lg border border-gray-200 bg-gray-50 text-sm focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100">

    <button type="submit" class="h-10 px-5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg whitespace-nowrap">
        + Tambah
    </button>
</form>
            </div>
            
            <div class="bg-white shadow-sm rounded-xl p-6">
                <div class="flex justify-between items-center mb-4 border-b pb-2">
                    <h3 class="text-sm font-semibold text-gray-400 uppercase">
                       📋 Daftar Kategori
                    </h3>
                    <span class="text-xs bg-gray-100 px-2 py-1 rounded">
                        {{ $kategoris->count() }}
                    </span>
                </div>

                <table class="min-w-full">
                    <thead>
                        <tr class="text-xs text-gray-400 uppercase">
                            <th class="text-left p-2">Nama</th>
                            <th class="text-right p-2">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">
                        @forelse ($kategoris as $k)
                            <tr>
                                <td class="p-2 text-sm text-gray-700">
                                    {{ $k->nama_kategori }}
                                </td>

                                <td class="p-2 text-right">
                                    <div class="flex justify-end gap-2">

                                        {{-- EDIT --}}
                                        <a href="{{ route('admin.kategori.edit', $k->id) }}"
                                           class="px-3 py-1 text-xs bg-indigo-100 text-indigo-600 rounded hover:bg-indigo-200">
                                            Edit
                                        </a>

                                        {{-- DELETE --}}
                                        <form action="{{ route('admin.kategori.destroy', $k->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('Hapus kategori ini?')"
                                                class="px-3 py-1 text-xs bg-red-100 text-red-600 rounded hover:bg-red-200">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center p-4 text-gray-400">
                                    Belum ada kategori
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>