@php($isAdmin = Auth::check() && Auth::user()->roles()->where('slug', 'admin')->exists())

<nav x-data="{ open: false }" class="sticky top-0 z-40 border-b border-white/10 bg-[#0B3D42] text-white shadow-sm">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-[4.5rem] items-center justify-between gap-4">
            <div class="flex min-w-0 items-center gap-8">
                <a href="{{ route('products.index') }}" class="inline-flex shrink-0 items-center rounded-xl bg-white px-2 py-1 text-[#0B3D42]">
                    <x-application-logo class="h-9" />
                </a>

                <div class="hidden h-full items-center gap-6 lg:flex">
                    @auth
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                            Dashboard
                        </x-nav-link>
                    @endauth
                    <x-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')">
                        Katalog
                    </x-nav-link>
                    @auth
                        @if ($isAdmin)
                            <x-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')">
                                Kategori
                            </x-nav-link>
                            <x-nav-link :href="route('admin.orders.index')" :active="request()->routeIs('admin.orders.*')">
                                Pesanan
                            </x-nav-link>
                        @else
                            <x-nav-link :href="route('cart.index')" :active="request()->routeIs('cart.*')">
                                Keranjang
                            </x-nav-link>
                            <x-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.*')">
                                Pesanan Saya
                            </x-nav-link>
                            <x-nav-link :href="route('addresses.index')" :active="request()->routeIs('addresses.*')">
                                Alamat
                            </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="hidden items-center gap-4 lg:flex">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-medium text-white/90 transition hover:bg-white/10 hover:text-white focus:outline-none focus:ring-2 focus:ring-[#9FC0BD]/60">
                                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#9FC0BD] text-xs font-bold text-[#0B3D42]">
                                    {{ str($isAdmin ? 'Admin' : Auth::user()->name)->substr(0, 1)->upper() }}
                                </span>
                                <span>{{ Auth::user()->name }}</span>
                                <svg class="h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">Profil</x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                    Keluar
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-white/80 transition hover:text-white">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-xl bg-[#9FC0BD] px-4 py-2 text-sm font-semibold text-[#0B3D42] transition hover:bg-white">
                        Daftar
                    </a>
                @endauth
            </div>

            <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-label="Buka navigasi"
                class="inline-flex items-center justify-center rounded-xl p-2 text-white transition hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-[#9FC0BD]/60 lg:hidden">
                <svg x-show="!open" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg x-show="open" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m6 6 12 12M18 6 6 18" />
                </svg>
            </button>
        </div>
    </div>

    <div x-show="open" x-transition class="border-t border-white/10 bg-[#0B3D42] px-4 pb-4 pt-3 lg:hidden">
        <div class="space-y-1">
            @auth
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">Dashboard</x-responsive-nav-link>
            @endauth
            <x-responsive-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')">Katalog</x-responsive-nav-link>
            @auth
                @if ($isAdmin)
                    <x-responsive-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')">Kategori</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.orders.index')" :active="request()->routeIs('admin.orders.*')">Pesanan</x-responsive-nav-link>
                @else
                    <x-responsive-nav-link :href="route('cart.index')" :active="request()->routeIs('cart.*')">Keranjang</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.*')">Pesanan Saya</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('addresses.index')" :active="request()->routeIs('addresses.*')">Alamat</x-responsive-nav-link>
                @endif
            @else
                <x-responsive-nav-link :href="route('login')">Masuk</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('register')">Daftar</x-responsive-nav-link>
            @endauth
        </div>

        @auth
            <div class="mt-4 border-t border-white/10 pt-4">
                <div class="px-3">
                    <p class="font-semibold text-white">{{ Auth::user()->name }}</p>
                    <p class="mt-1 text-sm text-white/65">{{ Auth::user()->email }}</p>
                </div>
                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')">Profil</x-responsive-nav-link>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full border-l-4 border-transparent py-2 ps-3 pe-4 text-start text-base font-medium text-white/75 transition hover:border-[#9FC0BD]/70 hover:bg-white/5 hover:text-white">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        @endauth
    </div>
</nav>
