<nav x-data="{ open: false }" class="bg-neutral-0 border-b border-neutral-200 print:hidden">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 md:px-8 xl:px-20">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center">
                        <img src="{{ asset('images/logo/Horizontal_Emerald.png') }}" alt="SI-TANI" class="block h-9 w-auto">
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    <x-nav-link :href="route('farmer.commodities.index')" :active="request()->routeIs('farmer.commodities.*')">
                        {{ __('Komoditas Saya') }}
                    </x-nav-link>
                    <x-nav-link :href="route('farmer.offers.index')" :active="request()->routeIs('farmer.offers.*')">
                        {{ __('Tawaran Masuk') }}
                    </x-nav-link>
                    <x-nav-link :href="route('trader.commodities.index')" :active="request()->routeIs('trader.commodities.*')">
                        {{ __('Cari Komoditas') }}
                    </x-nav-link>
                    <x-nav-link :href="route('trader.offers.index')" :active="request()->routeIs('trader.offers.*')">
                        {{ __('Tawaran Saya') }}
                    </x-nav-link>
                    <x-nav-link :href="route('rekap.index')" :active="request()->routeIs('rekap.*') || request()->routeIs('recap-periods.*')">
                        {{ __('Rekap Kontrak') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-[6px] text-neutral-700 bg-neutral-0 hover:text-neutral-900 focus:outline-none focus:ring-2 focus:ring-brand-800 transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1.5">
                                <x-ui.icon name="angle-down" class="w-3.5 h-3.5 text-[#737D75]" />
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-[6px] text-[#46514A] hover:text-[#202923] hover:bg-[#F5F7F4] focus:outline-none focus:ring-2 focus:ring-[#205438]/20 transition">
                    <span x-show="! open">
                        <x-ui.icon name="menu-burger" class="w-5 h-5" />
                    </span>
                    <span x-show="open" x-cloak>
                        <x-ui.icon name="cross" class="w-5 h-5" />
                    </span>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('farmer.commodities.index')" :active="request()->routeIs('farmer.commodities.*')">
                {{ __('Komoditas Saya') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('farmer.offers.index')" :active="request()->routeIs('farmer.offers.*')">
                {{ __('Tawaran Masuk') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('trader.commodities.index')" :active="request()->routeIs('trader.commodities.*')">
                {{ __('Cari Komoditas') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('trader.offers.index')" :active="request()->routeIs('trader.offers.*')">
                {{ __('Tawaran Saya') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('rekap.index')" :active="request()->routeIs('rekap.*') || request()->routeIs('recap-periods.*')">
                {{ __('Rekap Kontrak') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
