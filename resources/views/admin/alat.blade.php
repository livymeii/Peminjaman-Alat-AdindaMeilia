<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Alat') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto space-y-6">

            {{-- ALERT --}}
            @if(session('success'))
                <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-lg shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            {{-- FORM TAMBAH --}}
            <div class="bg-white shadow-md rounded-2xl p-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">
                    ➕ Tambah Alat
                </h3>

                <form action="{{ route('admin.alat.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-3">
                    @csrf

                    <input type="text" name="nama_alat" placeholder="Masukkan nama alat..."
                        class="flex-1 rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm text-sm px-4 py-2">

                    <select name="kategori_id"
                        class="flex-1 rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm text-sm px-4 py-2">
                        <option value="">Pilih Kategori</option>
                        @foreach($kategoris as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                        @endforeach
                    </select>

                    <input type="number" name="stok" placeholder="Masukkan stok..."
                        class="flex-1 rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm text-sm px-4 py-2">

                    <input type="file" name="foto"
                         class="flex-1 rounded-xl border-gray-300 text-sm px-4 py-2">

                    <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-xl text-sm font-semibold transition duration-200 shadow">
                        Simpan Alat
                    </button>
                </form>
            </div>

            {{-- TABEL --}}
            <div class="bg-white shadow-md rounded-2xl p-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">
                    📋 Daftar Alat
                </h3>

                <div class="overflow-hidden rounded-xl border">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                            <tr>
                                <th class="px-4 py-3 text-left">Nama Alat</th>
                                <th class="px-4 py-3 text-left">Foto</th>
                                <th class="px-4 py-3 text-left">Kategori</th>
                                <th class="px-4 py-3 text-center">Stok</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y">
                            @foreach ($alats as $a)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3 text-gray-800 font-medium">
                                    {{ $a->nama_alat }}
                                </td>
                            <td class="px-4 py-3">
                            @if($a->foto)
                                <img src="{{ asset('storage/' . $a->foto) }}" 
                                    class="w-16 h-16 object-cover rounded-lg">
                            @else
                                <span class="text-gray-400 text-xs">Tidak ada</span>
                            @endif
                        </td>
                                <td class="px-4 py-3 text-gray-800 font-medium">
                                    {{ $a->kategori->nama_kategori }}
                                </td>
                                <td class="px-4 py-3 text-gray-800 font-medium">
                                    {{ $a->stok }}
                                </td>
                                <td class="px-4 py-3 text-right space-x-2">

                                    {{-- EDIT --}}
                                    <a href="{{ route('admin.alat.edit', $a->id) }}"
                                        class="inline-block bg-blue-100 text-blue-700 px-3 py-1 rounded-lg text-xs font-semibold hover:bg-blue-200 transition">
                                        Edit
                                    </a>

                                    {{-- DELETE --}}
                                    <form action="{{ route('admin.alat.destroy', $a->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')

                                        <button onclick="return confirm('Yakin mau hapus?')"
                                            class="bg-red-100 text-red-700 px-3 py-1 rounded-lg text-xs font-semibold hover:bg-red-200 transition">
                                            Hapus
                                        </button>
                                    </form>

                                </td>
                            </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>