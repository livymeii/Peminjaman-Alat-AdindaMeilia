<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit User
        </h2>
    </x-slot>

    <div class="py-12"> 
        <div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow">

            <form action="{{ route('admin.user.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <label class="block mb-2 text-sm text-gray-600">Nama User</label>
                <input type="text" name="name" value="{{ $user->name }}" class="w-full border rounded-lg px-3 py-2 mb-4" required>
                <label class="block mb-2 text-sm text-gray-600">Email</label>
                <input type="Email" name="email" value="{{ $user->email }}" class="w-full border rounded-lg px-3 py-2 mb-4" required>

        <select name="role"
            class="flex-1 rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm text-sm px-4 py-2">
                <option value="">Pilih Role</option>
                <option value="admin">admin</option>
                <option value="petugas">petugas</option>
                <option value="peminjam">peminjam</option>
        </select>

                <div class="flex justify-between">
                    <a href="{{ route('admin.user') }}"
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