<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit Kategori
        </h2>
    </x-slot>

    <div class="py-12"> 
        <div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow">

            <form action="{{ route('admin.alat.update', $alat->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div>
                <label class="block mb-2 text-sm text-gray-600">Nama Alat</label>
                <input type="text" name="nama_alat" value="{{ $alat->nama_alat }}" class="w-full border rounded-lg px-3 py-2 mb-4" required>
                </div>

                <div class="mb-4">
                    <label for="block text-gray-700 text-sm font-bold mb-2">Kategori</label>
                    <select name="kategori_id" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                        @foreach ($kategoris as $k)
                            <option value="{{ $k->id }}" {{ $alat->kategori_id ==  $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kategori}}
                            </option>
                        @endforeach
                    </select>

                    <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">stok</label>
                    <input type="number" name="stok" value="{{ $alat->stok }}"
                    class="shadow appearance-none borber rounded w-full py-2 px-3 text-gray-700 leading tight focus:outline-none focus:shadow-outline" required>
                    </div>

                    <!-- <div class="flex items-center justify-between mt-6">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" >
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('admin.dashboard') }}" class="innline-block align-baseline font-bold text-sm text-gray-500 hover:text-gray-800">
                            Batal
                        </a>
                    </div> -->

                </div>
                <div class="flex justify-between">
                    <a href="{{ route('admin.alat') }}"
                       class="text-gray-500 text-sm">
                        ← Kembali
                    </a>

                    <button class="bg-indigo-600 text-white px-4 py-2 rounded">
                        Update
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>