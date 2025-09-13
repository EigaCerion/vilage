
<nav x-data="navbar()" x-cloak @keydown.escape.window="closeAll()" role="navigation" aria-label="Main navigation"
    class="bg-white shadow sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <!-- Logo -->
            <div class="flex items-center">
                @if ($profil && $profil->logo)
                    <img src="{{ asset('storage/' . $profil->logo) }}" alt="Logo Desa" class="h-10 w-auto rounded-full">
                @else
                    <img src="{{ asset('images/logo-laravel.svg') }}" alt="Logo Default" class="h-10 w-auto">
                @endif
                <span class="font-extrabold text-emerald-800 text-lg">Profil Desa</span>
            </div>

            <!-- Menu Desktop -->
            <div class="hidden md:flex space-x-2 items-center">
                <a href="{{ route('home') }}" wire:navigate
                    class="px-3 py-2 rounded-md text-sm font-medium text-gray-800 hover:bg-emerald-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">Beranda</a>

                <!-- Dropdown Profil Desa -->
                <div class="relative" @mouseenter="dropdownOpen = true" @mouseleave="dropdownOpen = false">
                    <button @click="toggleDropdown" :aria-expanded="dropdownOpen.toString()" aria-haspopup="true"
                        class="px-3 py-2 rounded-md text-sm font-medium text-gray-800 hover:bg-emerald-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500 flex items-center space-x-2">
                        <span>Profil Desa</span>
                        <svg :class="{ 'transform rotate-180': dropdownOpen }"
                            class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="dropdownOpen" x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 transform scale-95 -translate-y-1"
                        x-transition:enter-end="opacity-100 transform scale-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 transform scale-100 translate-y-0"
                        x-transition:leave-end="opacity-0 transform scale-95 -translate-y-1" x-cloak role="menu"
                        aria-label="Profil Desa submenu"
                        class="absolute left-0 mt-2 w-56 bg-white shadow-lg rounded-md py-2 z-50 ring-1 ring-black ring-opacity-5">
                        <a href="{{ route('profil') }}" role="menuitem"
                            class="block px-4 py-2 text-sm text-gray-800 hover:bg-emerald-700 hover:text-white focus:outline-none">Tentang
                            Desa</a>
                        <a href="{{ route('ppid.public') }}" role="menuitem"
                            class="block px-4 py-2 text-sm text-gray-800 hover:bg-emerald-700 hover:text-white focus:outline-none">PPID</a>
                        <a href="#" role="menuitem"
                            class="block px-4 py-2 text-sm text-gray-800 hover:bg-emerald-700 hover:text-white focus:outline-none">Dokumentasi
                            Video</a>
                        <a href="{{ route('aparatur') }}" role="menuitem"
                            class="block px-4 py-2 text-sm text-gray-800 hover:bg-emerald-700 hover:text-white focus:outline-none">Aparatur
                            Desa</a>
                    </div>
                </div>

                <a href="{{ route('berita.index') }}"wire:navigate class="px-3 py-2 rounded-md text-sm font-medium text-gray-800 hover:bg-emerald-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">Berita Desa</a>
                <a href="#" class="px-3 py-2 rounded-md text-sm font-medium text-gray-800 hover:bg-emerald-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">Pemerintahan</a>
                <a href="#" class="px-3 py-2 rounded-md text-sm font-medium text-gray-800 hover:bg-emerald-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">Statistik</a>
                <a href="#" class="px-3 py-2 rounded-md text-sm font-medium text-gray-800 hover:bg-emerald-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">Infografik</a>
            </div>

            <!-- Tombol Hamburger (Mobile) -->
            <div class="flex items-center md:hidden">
                <button @click="toggleMobileMenu" :aria-expanded="open.toString()" aria-controls="mobile-menu"
                    class="p-2 rounded-md text-gray-800 hover:bg-emerald-100 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <svg x-show="!open" class="w-6 h-6 transition-opacity duration-200" fill="none"
                        stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                    <svg x-show="open" class="w-6 h-6 transition-opacity duration-200" fill="none"
                        stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Menu Mobile -->
    <div x-show="open" x-cloak id="mobile-menu" class="md:hidden bg-white border-t text-black"
        x-transition:enter="transition ease-out duration-250"
        x-transition:enter-start="opacity-0 transform -translate-y-2"
        x-transition:enter-end="opacity-100 transform translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 transform translate-y-0"
        x-transition:leave-end="opacity-0 transform -translate-y-2">
        <div class="px-4 py-3 space-y-2">
            <a href="{{ route('home') }}" wire:navigate
                class="block px-3 py-2 rounded-md text-base font-medium text-gray-800 hover:bg-emerald-700 hover:text-white focus:outline-none">Beranda</a>

            <!-- Dropdown Mobile -->
            <div>
                <button @click="toggleMobileDropdown"
                    class="w-full flex justify-between items-center px-3 py-2 rounded-md text-base font-medium text-gray-800 hover:bg-emerald-100 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <span>DesaKu</span>
                    <svg :class="{ 'transform rotate-180': mobileDropdownOpen }"
                        class="ml-2 w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor"
                        stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div x-show="mobileDropdownOpen" x-cloak x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 transform -translate-y-1"
                    x-transition:enter-end="opacity-100 transform translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 transform translate-y-0"
                    x-transition:leave-end="opacity-0 transform -translate-y-1" class="mt-2 pl-4 space-y-1">
                    <a href="profil-desa"
                        class="block px-3 py-2 rounded-md text-base font-medium text-gray-800 hover:bg-emerald-700 hover:text-white focus:outline-none">Tentang
                        Desa</a>
                    <a href="{{ route('aparatur') }}"
                        class="block px-3 py-2 rounded-md text-base font-medium text-gray-800 hover:bg-emerald-700 hover:text-white focus:outline-none">Aparatur
                        Desa</a>
                    <a href="#"
                        class="block px-3 py-2 rounded-md text-base font-medium text-gray-800 hover:bg-emerald-700 hover:text-white focus:outline-none">Pelayanan
                        Desa</a>
                    <a href="#"
                        class="block px-3 py-2 rounded-md text-base font-medium text-gray-800 hover:bg-emerald-700 hover:text-white focus:outline-none">PPID</a>
                </div>
            </div>

            <a href="{{ route('berita.index') }}" wire:navigate
                class="block px-3 py-2 rounded-md text-base font-medium text-gray-800 hover:bg-emerald-700 hover:text-white focus:outline-none">Berita Desa</a>
            <a href="#"
                class="block px-3 py-2 rounded-md text-base font-medium text-gray-800 hover:bg-emerald-700 hover:text-white focus:outline-none">Pemerintahan</a>
            <a href="#"
                class="block px-3 py-2 rounded-md text-base font-medium text-gray-800 hover:bg-emerald-700 hover:text-white focus:outline-none">Statistik</a>
            <a href="#"
                class="block px-3 py-2 rounded-md text-base font-medium text-gray-800 hover:bg-emerald-700 hover:text-white focus:outline-none">Infografik</a>
            <a href="#"
                class="block px-3 py-2 rounded-md text-base font-medium text-gray-800 hover:bg-emerald-700 hover:text-white focus:outline-none">Dokumentasi
                Video</a>
        </div>
    </div>
</nav>

<!-- Alpine component (letakkan sekali di layout/footer jika sudah ada) -->
<script>
    function navbar() {
        return {
            open: false,
            dropdownOpen: false,
            mobileDropdownOpen: false,
            toggleMobileMenu() {
                this.open = !this.open;
                if (!this.open) {
                    this.mobileDropdownOpen = false
                }
            },
            toggleDropdown() {
                this.dropdownOpen = !this.dropdownOpen
            },
            toggleMobileDropdown() {
                this.mobileDropdownOpen = !this.mobileDropdownOpen
            },
            closeAll() {
                this.open = false;
                this.dropdownOpen = false;
                this.mobileDropdownOpen = false
            }
        }
    }
</script>
