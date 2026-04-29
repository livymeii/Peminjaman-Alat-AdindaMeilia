<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit Kategori
        </h2>
    </x-slot>

    <div class="py-12"> 
        <div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow">

            <form action="{{ route('admin.kategori.update', $kategori->id) }}" method="POST">
                @csrf
                @method('PUT')

                <label class="block mb-2 text-sm text-gray-600">Nama Kategori</label>
                <input type="text" name="nama_kategori" value="{{ $kategori->nama_kategori }}" class="w-full border rounded-lg px-3 py-2 mb-4" required>

                <div class="flex justify-between">
                    <a href="{{ route('admin.kategori') }}"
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