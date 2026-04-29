<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Petugas
        </h2>
    </x-slot>
   
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-2">Halo, Petugas 👋</h3>

                    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Pesan Sukses --}}
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Pesan Error --}}
            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Error Validasi --}}
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

                        {{-- TABEL --}}
            <div class="bg-white shadow-md rounded-2xl p-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">
                    📋 Daftar Permintaan Peminjaman
                </h3>

                <div class="overflow-hidden rounded-xl border">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                            <tr>
                                <th class="px-4 py-3 text-left">Peminjam</th>
                                <th class="px-4 py-3 text-left">Alat</th>
                                <th class="px-4 py-3 text-left">Foto</th>
                                <th class="px-4 py-3 text-center">Tanggal</th>
                                <th class="px-4 py-3 text-right">Status</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>

                    <tbody class="divide-y">
                        @forelse ($peminjamans as $p)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 text-gray-800 font-medium">
                                {{ $p->user->name }}
                            </td>
                            <td class="px-4 py-3 text-gray-800 font-medium">
                                {{ $p->alat->nama_alat }}
                            </td>
                            <td class="px-4 py-3">
                                @if($p->alat->foto)
                                    <img src="{{ asset('storage/' . $p->alat->foto) }}"
                                        class="w-12 h-12 object-contain bg-gray-50 rounded-lg p-1">
                                @else
                                    <div class="w-12 h-12 bg-gray-100 flex items-center justify-center rounded text-gray-400 text-xs">
                                        -
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-800 font-medium">
                                {{ $p->tanggal_pinjam }}
                                <span class="text-xs text-gray-400">s/d</span>
                                {{ $p->tanggal_kembali }}
                            </td>

                            {{-- STATUS --}}
                            <td class="px-4 py-3 text-right">
                                @if ($p->status == 'menunggu')
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        Menunggu
                                    </span>
                                @elseif ($p->status == 'disetujui')
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                        Sedang Dipinjam
                                    </span>
                                @elseif ($p->status == 'ditolak')
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                        Ditolak
                                    </span>
                                @elseif ($p->status == 'kembali')
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                        Selesai
                                    </span>
                                    <div class="text-xs text-gray-400 mt-1">
                                        Kembali: {{ $p->tgl_dikembalikan }}
                                    </div>
                                @endif
                            </td>

        {{-- AKSI --}}
        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
            @if ($p->status == 'menunggu')
                <div class="flex justify-end gap-2">
                    <form action="{{ route('petugas.approve', $p->id) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-xs font-bold">
                            terima
                        </button>
                    </form>

                    <form action="{{ route('petugas.reject', $p->id) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs font-bold">
                            tolak
                        </button>
                    </form>
                </div>

            @elseif ($p->status == 'disetujui')
                <form action="{{ route('petugas.return', $p->id) }}" method="POST">
                    @csrf @method('PATCH')
                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs font-bold">
                        proses pengembalian
                    </button>
                </form>
            @else
                <span class="text-gray-400 text-xs"> - Selesai -</span>
            @endif
        </td>
    </tr>

    @empty
    <tr>
        <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500 italic">
            Tidak ada permintaan peminjaman baru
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
