<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Riwayat Peminjaman') }}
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

            {{-- TABEL --}}
            <div class="bg-white shadow-md rounded-2xl p-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">
                    📋 Daftar Riwayat Pinjam
                </h3>

                <div class="overflow-hidden rounded-xl border">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                            <tr>
                                <th class="px-4 py-3 text-left">Alat</th>
                                <th class="px-4 py-3 text-left">Jml</th>
                                <th class="px-4 py-3 text-center">Durasi Pinjam</th>
                                <th class="px-4 py-3 text-right">Status</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y">
                            @forelse ($peminjamans as $r)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-4 py-3 text-gray-800 font-medium">
                                        {{ $r->alat->nama_alat }}
                                    </td>

                                    <td class="px-4 py-3 text-gray-800">
                                        {{ $r->jumlah }} Unit
                                    </td>

                                    <td class="px-4 py-3 text-gray-800">
                                        {{ $r->tanggal_pinjam }}
                                        <span class="mx-1 text-gray-400">s/d</span>
                                        {{ $r->tanggal_kembali }}
                                    </td>

                                    <td class="px-4 py-3 text-right">
                                        @if ($r->status == 'menunggu')
                                            <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">
                                                Menunggu
                                            </span>

                                        @elseif ($r->status == 'disetujui')
                                            <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                                                Sedang Dipinjam
                                            </span>

                                        @elseif ($r->status == 'ditolak')
                                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">
                                                Ditolak
                                            </span>

                                        @elseif ($r->status == 'kembali')
                                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                                                Selesai
                                            </span>
                                            <div class="text-xs text-gray-400 mt-1">
                                                Balik: {{ $r->tgl_dikembalikan }}
                                            </div>

                                        @else
                                            <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">
                                                {{ strtoupper($r->status) }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">
                                        Belum ada Riwayat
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