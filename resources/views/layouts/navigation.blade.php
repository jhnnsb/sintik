<nav x-data="{ open: false }" class="relative z-50 bg-[#3b2a86]/85 backdrop-blur border-b border-white/20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 shrink-0">
                    <img src="{{ asset('images/logo-ntik.png') }}" alt="Logo NTIK" class="h-10 w-auto
                        object-contain">
                    <span class="text-xl tracking-[0.25em] text-white"
                        style="font-family:'Cinzel',serif">NTIK</span>
                </a>
                <div class="hidden sm:block h-7 w-px bg-white/30 mx-5"></div>

                <!-- Menu -->
                <div class="hidden sm:flex items-center gap-2">
                <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                <x-ikon nama="rumah" class="w-4 h-4" /> Dashboard
                </x-nav-link>
                <x-nav-link :href="route('lokasi.index')" :active="request()->routeIs('lokasi.*')">
                <x-ikon nama="gedung" class="w-4 h-4" /> Distrik
                </x-nav-link>
                <x-nav-link :href="route('aset.index')" :active="request()->routeIs('aset.*')">
                <x-ikon nama="alat" class="w-4 h-4" /> Tribut
                </x-nav-link>
                <x-nav-link :href="route('laporan.index')" :active="request()->routeIs('laporan.*')">
                <x-ikon nama="kertas" class="w-4 h-4" /> Log Arena
                </x-nav-link>
                </div>
                </div>

            <!-- Menu pengguna -->
            <div class="hidden sm:flex sm:items-center sm:ml-6">
            <x-dropdown align="right" width="48">
            <x-slot name="trigger">
            <button class="inline-flex items-center px-4 py-2 border border-white/40 text-sm
            leading-4
            font-medium rounded-full text-white bg-white/10 hover:bg-white/20
            focus:outline-none transition ease-in-out duration-150">
            <div>{{ Auth::user()->name }}</div>
            <div class="ml-1">
            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0
            0 20 20">
            <path fill-rule="evenodd" clip-rule="evenodd"
            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414
            1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" />
            </svg>
            </div>
            </button>
            </x-slot>
            <x-slot name="content">
            <x-dropdown-link :href="route('profile.edit')">Profile</x-dropdown-link>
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

            <!-- Tombol menu (HP) -->
            <div class="-mr-2 flex items-center sm:hidden">
            <button @click="open = ! open"
            class="inline-flex items-center justify-center p-2 rounded-md text-white/85
            hover:bg-white/15 focus:outline-none">
            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex"
            stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4
            12h16M4 18h16" />
            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden"
            stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6
            6l12 12" />
            </svg>
            </button>
            </div>
            </div>
            </div>

            <!-- Menu HP -->
            <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-white/20">
            <div class="pt-2 pb-3 space-y-1 px-4">
            <a href="{{ route('dashboard') }}"
            class="block rounded-lg px-3 py-2 text-white {{ request()->routeIs('dashboard') ? 'bg-white/25'
            : 'hover:bg-white/15' }}">Dashboard</a>
            <a href="{{ route('lokasi.index') }}"
            class="block rounded-lg px-3 py-2 text-white {{ request()->routeIs('lokasi.*') ? 'bg-white/25' :
            'hover:bg-white/15' }}">Distrik</a>
            <a href="{{ route('aset.index') }}"
            class="block rounded-lg px-3 py-2 text-white {{ request()->routeIs('aset.*') ? 'bg-white/25' :
            'hover:bg-white/15' }}">Tribut</a>
            <a href="{{ route('laporan.index') }}"
            class="block rounded-lg px-3 py-2 text-white {{ request()->routeIs('laporan.*') ? 'bg-white/25'
            : 'hover:bg-white/15' }}">Log Arena</a>
            </div>
            <div class="pt-3 pb-3 border-t border-white/20 px-4">
            <div class="font-medium text-white">{{ Auth::user()->name }}</div>
            <div class="text-sm text-white/70">{{ Auth::user()->email }}</div>
            <div class="mt-3 space-y-1">
            <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-white
            hover:bg-white/15">Profile</a>
            <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="block w-full text-left rounded-lg px-3 py-2 text-white
            hover:bg-white/15">
            Log Out
            </button>
            </form>
            </div>
            </div>
            </div>
            </nav>