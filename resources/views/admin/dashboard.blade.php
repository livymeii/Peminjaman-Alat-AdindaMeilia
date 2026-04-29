<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Admin
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

          
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold">Halo, Admin 👋</h3>
            </div>

            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

              
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">Total Barang Dipinjam</p>
                    <p class="text-3xl font-bold text-gray-800">
                        {{ $totalBarangDipinjam ?? 0 }}
                    </p>
                </div>

               
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">Peminjaman Aktif</p>
                    <p class="text-3xl font-bold text-yellow-600">
                        {{ $peminjamanAktif ?? 0 }}
                    </p>
                    <p class="text-xs text-gray-400 mt-1">
                        (Menunggu & Dipinjam)
                    </p>
                </div>

              
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">Peminjaman Selesai</p>
                    <p class="text-3xl font-bold text-green-600">
                        {{ $peminjamanSelesai ?? 0 }}
                    </p>
                </div>

            </div>

        
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-base font-semibold text-gray-700 mb-4">
                    Peminjaman Terbaru
                </h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left text-gray-600">
                        <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                            <tr>
                                <th class="px-4 py-3">#</th>
                                <th class="px-4 py-3">User</th>
                                <th class="px-4 py-3">Alat</th>
                                <th class="px-4 py-3">Tanggal</th>
                                <th class="px-4 py-3">Status</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse($peminjamanTerbaru ?? [] as $index => $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">{{ $index + 1 }}</td>

                                <td class="px-4 py-3">
                                    {{ $item->user->name ?? '-' }}
                                </td>

                                <td class="px-4 py-3">
                                    {{ $item->alat->nama_alat ?? '-' }}
                                </td>

                                <td class="px-4 py-3">
                                    {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}
                                </td>

                                <td class="px-4 py-3">
                                    @php
                                        $statusClass = match($item->status) {
                                            'menunggu' => 'bg-gray-100 text-gray-600',
                                            'dipinjam' => 'bg-yellow-100 text-yellow-700',
                                            'dikembalikan' => 'bg-green-100 text-green-700',
                                            default => 'bg-red-100 text-red-700',
                                        };
                                    @endphp

                                    <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $statusClass }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                            </tr>

                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-6 text-gray-400">
                                    Belum ada data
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