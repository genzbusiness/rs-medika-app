<nav x-data="{ open: false }" class="bg-white border-b border-slate-200/80 sticky top-0 z-50 shadow-sm">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center space-x-8">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                        <div class="w-9 h-9 rounded-xl bg-teal-600 flex items-center justify-center text-white font-bold shadow-sm group-hover:bg-teal-700 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                            </svg>
                        </div>
                        <span class="font-bold text-lg tracking-tight text-slate-900 group-hover:text-teal-600 transition-colors">
                            RS Medika <span class="text-teal-600 font-extrabold">Online</span>
                        </span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-1 md:-my-px md:flex items-center">
                    @auth
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-teal-50 text-teal-700 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                                Dashboard
                            </a>
                            <a href="{{ route('admin.queue.index') }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.queue.*') ? 'bg-teal-50 text-teal-700 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                                Kelola Antrean
                            </a>
                            <a href="{{ route('admin.doctors.index') }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.doctors.*') ? 'bg-teal-50 text-teal-700 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                                Dokter & Jadwal
                            </a>
                            <a href="{{ route('admin.polyclinics.index') }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.polyclinics.*') ? 'bg-teal-50 text-teal-700 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                                Poliklinik
                            </a>
                            <a href="{{ route('admin.rooms.index') }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.rooms.*') ? 'bg-teal-50 text-teal-700 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                                Kamar Inap
                            </a>
                        @else
                            <a href="{{ route('patient.register') }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('patient.register') ? 'bg-teal-50 text-teal-700 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                                Daftar Online
                            </a>
                            <a href="{{ route('patient.history') }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('patient.history') ? 'bg-teal-50 text-teal-700 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                                Riwayat Berobat
                            </a>
                            <a href="{{ route('schedule.index') }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('schedule.index') ? 'bg-teal-50 text-teal-700 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                                Jadwal Dokter
                            </a>
                            <a href="{{ route('rooms.index') }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('rooms.index') ? 'bg-teal-50 text-teal-700 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                                Status Kamar
                            </a>
                        @endif
                    @else
                        <a href="{{ route('home') }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('home') ? 'bg-teal-50 text-teal-700 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                            Beranda
                        </a>
                        <a href="{{ route('schedule.index') }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('schedule.index') ? 'bg-teal-50 text-teal-700 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                            Jadwal Dokter
                        </a>
                        <a href="{{ route('rooms.index') }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('rooms.index') ? 'bg-teal-50 text-teal-700 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                            Monitoring Kamar
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Settings Dropdown / Auth Buttons -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    <div class="me-3 px-2.5 py-1 rounded-lg text-xs font-semibold {{ Auth::user()->isAdmin() ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-teal-50 text-teal-800 border border-teal-200' }}">
                        {{ Auth::user()->isAdmin() ? 'Petugas RS' : 'Pasien' }}
                    </div>

                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3.5 py-2 border border-slate-200 text-sm leading-4 font-semibold rounded-xl text-slate-700 bg-slate-50 hover:bg-slate-100 hover:text-slate-900 focus:outline-none transition duration-150">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ms-2 text-slate-400">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                Profil Saya
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();" class="text-rose-600 hover:text-rose-700">
                                    Keluar (Logout)
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900 px-3 py-2">Masuk</a>
                        <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 bg-teal-600 border border-transparent rounded-xl font-semibold text-xs text-white uppercase tracking-wider hover:bg-teal-700 transition shadow-sm">Daftar Akun</a>
                    </div>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-xl text-slate-500 hover:text-slate-700 hover:bg-slate-100 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white border-b border-slate-200">
        <div class="pt-2 pb-3 space-y-1 px-4">
            @auth
                @if(Auth::user()->isAdmin())
                    <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">Dashboard</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.queue.index')" :active="request()->routeIs('admin.queue.*')">Kelola Antrean</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.doctors.index')" :active="request()->routeIs('admin.doctors.*')">Dokter & Jadwal</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.polyclinics.index')" :active="request()->routeIs('admin.polyclinics.*')">Poliklinik</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.rooms.index')" :active="request()->routeIs('admin.rooms.*')">Kamar Inap</x-responsive-nav-link>
                @else
                    <x-responsive-nav-link :href="route('patient.register')" :active="request()->routeIs('patient.register')">Daftar Online</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('patient.history')" :active="request()->routeIs('patient.history')">Riwayat Berobat</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('schedule.index')" :active="request()->routeIs('schedule.index')">Jadwal Dokter</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('rooms.index')" :active="request()->routeIs('rooms.index')">Status Kamar</x-responsive-nav-link>
                @endif
            @else
                <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')">Beranda</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('schedule.index')" :active="request()->routeIs('schedule.index')">Jadwal Dokter</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('rooms.index')" :active="request()->routeIs('rooms.index')">Monitoring Kamar</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('login')">Masuk</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('register')">Daftar Akun Pasien</x-responsive-nav-link>
            @endauth
        </div>

        @auth
            <div class="pt-4 pb-3 border-t border-slate-200 px-4">
                <div class="font-bold text-sm text-slate-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-xs text-slate-500">{{ Auth::user()->email }}</div>
                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')">Profil Saya</x-responsive-nav-link>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                            Keluar
                        </x-responsive-nav-link>
                    </form>
                </div>
            </div>
        @endauth
    </div>
</nav>
