<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Peminjam
        </h2>
    </x-slot>
   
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

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-2">Halo, {{ auth()->user()->name }} 👋</h3>
                <!-- <p>Selamat datang di dashboard peminjam.</p> -->
            </div>

            <!-- form peminjaman -->
             <div>
                <div class="flex flex-col md:flex-row justify-between items-center mb-4">
                   <h3 class="text-lg font-medium text-gray-900 mb-2 md:mb-0"> Ajukan Peminjaman</h3>
                   
                   <form action="{{ route('peminjam.dashboard') }}" method="GET" class="flex gap-2 w-full md:w-auto">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari Nama Alat..."
                            class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm w-full md:w-64">
                            
                        <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded text-sm">
                            Cari
                        </button>

                        @if (request('search'))
                        <a href="{{ route('peminjam.dashboard') }}"
                            class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded text-sm flex items-center">
                            Reset
                        </a>
                        @endif
                    </form>
                </div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @forelse ($alats as $alat)
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 border border-gray-200">

            {{-- FOTO --}}
            @if($alat->foto)
                <div class="w-full h-24 bg-gray-50 rounded-lg mb-3 flex items-center justify-center">
                    <img src="{{ asset('storage/' . $alat->foto) }}"
                        class="max-h-20 object-contain transition hover:scale-105">
                </div>
            @else
                <div class="w-full h-24 bg-gray-100 flex items-center justify-center rounded-lg mb-3 text-gray-400 text-xs">
                    Tidak ada gambar
                </div>
            @endif

            {{-- NAMA + STOK --}}
            <div class="text-center mb-4">
                <h4 class="font-semibold text-sm text-gray-800">
                    {{ $alat->nama_alat }}
                </h4>
                <p class="text-xs text-gray-500">
                    Stok: {{ $alat->stok }}
                </p>
            </div>

            {{-- FORM --}}
            <form action="{{ route('pinjam.store') }}" method="POST">
                @csrf
                <input type="hidden" name="alat_id" value="{{ $alat->id }}">

                <div class="mb-3">
                    <label class="block text-xs font-medium text-gray-700 mb-1">
                        Jumlah (Maks: {{ $alat->stok }})
                    </label>
                    <input type="number" name="jumlah" min="1" max="{{ $alat->stok }}"
                        value="1" required
                        class="w-full rounded-md border-gray-300 shadow-sm text-sm">
                </div>

                <div class="mb-3">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Tgl Pinjam</label>
                    <input type="date" name="tanggal_pinjam" required min="{{ date('Y-m-d') }}"
                        class="w-full rounded-md border-gray-300 shadow-sm text-sm">
                </div>

                <div class="mb-4">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Kembali</label>
                    <input type="date" name="tanggal_kembali" required min="{{ date('Y-m-d') }}"
                        class="w-full rounded-md border-gray-300 shadow-sm text-sm">
                </div>

                @if ($alat->stok > 0)
                    <button type="submit"
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 rounded text-sm transition">
                        Pinjam
                    </button>
                @else
                    <button type="button"
                        class="w-full bg-gray-300 text-gray-500 font-semibold py-2 rounded text-sm cursor-not-allowed">
                        Habis
                    </button>
                @endif
            </form>

        </div>
    @empty
        <div class="col-span-1 md:col-span-3 text-center py-10 bg-gray-50 rounded-lg border-dashed border-gray-300">
            <p class="text-gray-500">Alat tidak ditemukan atau stok kosong.</p>
        </div>
    @endforelse
</div>
            </div>
        </div>
    </div>
</x-app-layout>