<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            {{-- LEFT --}}
            <div class="flex items-center">

                {{-- LOGO --}}
                <a href="
                    @if(Auth::user()->role == 'admin')
                        {{ route('admin.dashboard') }}
                    @elseif(Auth::user()->role == 'petugas')
                        {{ route('petugas.dashboard') }}
                    @else
                        {{ route('peminjam.dashboard') }}
                    @endif
                " class="flex items-center">
                    <x-application-logo class="h-9 w-auto text-gray-800" />
                </a>

                {{-- ADMIN MENU --}}
                @if(Auth::user()->role == 'admin')
                <div class="hidden sm:flex space-x-8 ms-10">
                    <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">Dashboard</x-nav-link>
                    <x-nav-link :href="route('admin.kategori')" :active="request()->routeIs('admin.kategori')">Kategori</x-nav-link>
                    <x-nav-link :href="route('admin.alat')" :active="request()->routeIs('admin.alat')">Alat</x-nav-link>
                    <x-nav-link :href="route('admin.user')" :active="request()->routeIs('admin.user')">User</x-nav-link>
                    <x-nav-link :href="route('admin.peminjaman')" :active="request()->routeIs('admin.peminjaman')">Peminjaman</x-nav-link>
                </div>
                @endif

                {{-- PEMINJAM MENU --}}
                @if(Auth::user()->role == 'peminjam')
                <div class="hidden sm:flex space-x-8 ms-10">
                    <x-nav-link :href="route('peminjam.dashboard')" 
                        :active="request()->routeIs('peminjam.dashboard')">
                        Dashboard
                    </x-nav-link>
                    <x-nav-link :href="route('peminjam.riwayat')" 
                        :active="request()->routeIs('peminjam.riwayat')">
                        Riwayat Peminjaman
                    </x-nav-link>
                </div>
                @endif

            </div>

            {{-- RIGHT (USER DROPDOWN) --}}
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">

                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 text-sm text-gray-500 bg-white hover:text-gray-700 rounded-md">
                            <div>{{ Auth::user()->name }}</div>
                            <svg class="ms-1 h-4 w-4 fill-current" viewBox="0 0 20 20">
                                <path d="M5.293 7.293L10 12l4.707-4.707 1.414 1.414L10 14.828 3.879 8.707z"/>
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>

                </x-dropdown>
            </div>

            {{-- HAMBURGER --}}
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open}" stroke="currentColor" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{'hidden': !open}" stroke="currentColor" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

        </div>
    </div>

</nav>