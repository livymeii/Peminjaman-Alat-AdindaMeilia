<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Peminjaman') }}
        </h2>
    </x-slot>

    {{-- ===== STYLE UNTUK CETAK ===== --}}
    <style>
        @media print {
            /* Sembunyikan semua elemen kecuali area cetak */
            body * {
                visibility: hidden;
            }

            #area-cetak,
            #area-cetak * {
                visibility: visible;
            }

            #area-cetak {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                padding: 20px;
            }

            /* Sembunyikan kolom Aksi saat cetak */
            .kolom-aksi {
                display: none !important;
            }

            /* Header cetak */
            #print-header {
                visibility: visible !important;
                display: block !important;
                text-align: center;
                margin-bottom: 16px;
            }

            /* Styling tabel saat cetak */
            #area-cetak table {
                width: 100%;
                border-collapse: collapse;
                font-size: 12px;
                font-family: Arial, sans-serif;
            }

            #area-cetak thead th {
                background-color: #f3f4f6 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                border: 1px solid #d1d5db;
                padding: 8px 10px;
                text-align: left;
                text-transform: uppercase;
                font-size: 10px;
                color: #374151;
            }

            #area-cetak tbody td {
                border: 1px solid #d1d5db;
                padding: 8px 10px;
                color: #111827;
            }

            #area-cetak tbody tr:nth-child(even) {
                background-color: #f9fafb !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            /* Badge status saat cetak */
            .badge-menunggu,
            .badge-disetujui,
            .badge-ditolak,
            .badge-kembali {
                padding: 2px 6px;
                border-radius: 4px;
                font-size: 10px;
                font-weight: 600;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .badge-menunggu  { background-color: #fef9c3 !important; color: #92400e !important; }
            .badge-disetujui { background-color: #dbeafe !important; color: #1e40af !important; }
            .badge-ditolak   { background-color: #fee2e2 !important; color: #991b1b !important; }
            .badge-kembali   { background-color: #dcfce7 !important; color: #166534 !important; }
        }
    </style>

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
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-700">
                        📋 Daftar Peminjaman
                    </h3>
                    <button onclick="window.print()"
                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow text-sm font-medium transition duration-200 flex items-center gap-2">
                        🖨️ Cetak
                    </button>
                </div>

                {{-- Header yang hanya muncul saat cetak --}}
                <div id="print-header" style="display:none;">
                    <h2 style="font-size:16px; font-weight:bold; margin:0;">Laporan Daftar Peminjaman Alat</h2>
                    <p style="font-size:11px; color:#6b7280; margin:4px 0 0;">Dicetak pada: {{ now()->format('d F Y, H:i') }} WIB</p>
                    <hr style="margin: 10px 0; border-color: #d1d5db;">
                </div>

                <div class="overflow-hidden rounded-xl border">
                    <div id="area-cetak" class="overflow-x-auto">

                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                                <tr>
                                    <th class="px-4 py-3 text-left">No</th>
                                    <th class="px-4 py-3 text-left">Peminjam</th>
                                    <th class="px-4 py-3 text-left">Alat</th>
                                    <th class="px-4 py-3 text-left">Periode Pinjam</th>
                                    <th class="px-4 py-3 text-left">Status</th>
                                    <th class="px-4 py-3 text-right kolom-aksi">Aksi</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y">
                                @foreach ($peminjamans as $i => $p)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-4 py-3 text-gray-500">{{ $i + 1 }}</td>

                                    <td class="px-4 py-3 text-gray-800 font-medium">
                                        {{ $p->user->name }}
                                    </td>

                                    <td class="px-4 py-3 text-gray-800">
                                        {{ $p->alat->nama_alat }}
                                    </td>

                                    <td class="px-4 py-3 text-gray-700 text-xs">
                                        <span class="font-medium">{{ $p->tanggal_pinjam }}</span>
                                        <span class="text-gray-400 mx-1">s/d</span>
                                        <span class="font-medium">{{ $p->tanggal_kembali }}</span>
                                    </td>

                                    <td class="px-4 py-3">
                                        @if ($p->status == 'menunggu')
                                            <span class="badge-menunggu px-2 py-1 inline-flex text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                Menunggu
                                            </span>
                                        @elseif ($p->status == 'disetujui')
                                            <span class="badge-disetujui px-2 py-1 inline-flex text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                                Sedang Dipinjam
                                            </span>
                                        @elseif ($p->status == 'ditolak')
                                            <span class="badge-ditolak px-2 py-1 inline-flex text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                                Ditolak
                                            </span>
                                        @elseif ($p->status == 'kembali')
                                            <span class="badge-kembali px-2 py-1 inline-flex text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                Selesai
                                            </span>
                                            <div class="text-xs text-gray-400 mt-1">
                                                Kembali: {{ $p->tgl_dikembalikan }}
                                            </div>
                                        @endif
                                    </td>

                                    <td class="px-4 py-3 text-right kolom-aksi">
                                        <form action="{{ route('admin.peminjaman.destroy', $p->id) }}" method="POST" class="inline">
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
    </div>

</x-app-layout>