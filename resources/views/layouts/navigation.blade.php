<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    @if(Auth::user()->user_type === 'admin')
                        <x-nav-link :href="route('admin.users')" :active="request()->routeIs('admin.users')">
                            {{ __('Verifikasi Pelanggan') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.rfqs')" :active="request()->routeIs('admin.rfqs*')">
                            {{ __('Review RFQ') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.orders')" :active="request()->routeIs('admin.orders*')">
                            {{ __('Kelola PO & Produksi') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.tickets')" :active="request()->routeIs('admin.tickets*')">
                            {{ __('Tiket Komplain') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.tenders')" :active="request()->routeIs('admin.tenders*')">
                            {{ __('Tender Bahan Baku') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.articles')" :active="request()->routeIs('admin.articles*')">
                            {{ __('Kelola Artikel') }}
                        </x-nav-link>
                    @elseif(Auth::user()->user_type === 'supplier')
                        <x-nav-link :href="route('supplier.tenders')" :active="request()->routeIs('supplier.tenders*')">
                            {{ __('Tender Aktif') }}
                        </x-nav-link>
                        <x-nav-link :href="route('supplier.bids')" :active="request()->routeIs('supplier.bids*')">
                            {{ __('Penawaran Saya') }}
                        </x-nav-link>
                    @else
                        <x-nav-link :href="route('client.rfqs.create')" :active="request()->routeIs('client.rfqs.create')">
                            <span class="text-[#004B87] font-bold">★ {{ __('Mulai RFQ Baru') }}</span>
                        </x-nav-link>
                        <x-nav-link :href="route('client.rfqs')" :active="request()->routeIs('client.rfqs')">
                            {{ __('RFQ Saya') }}
                        </x-nav-link>
                        <x-nav-link :href="route('client.orders')" :active="request()->routeIs('client.orders*')">
                            {{ __('Order & PO Saya') }}
                        </x-nav-link>
                        <x-nav-link :href="route('client.tickets')" :active="request()->routeIs('client.tickets*')">
                            {{ __('Komplain & Chat') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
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
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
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

            @if(Auth::user()->user_type === 'admin')
                <x-responsive-nav-link :href="route('admin.users')" :active="request()->routeIs('admin.users')">
                    {{ __('Verifikasi Pelanggan') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.rfqs')" :active="request()->routeIs('admin.rfqs*')">
                    {{ __('Review RFQ') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.orders')" :active="request()->routeIs('admin.orders*')">
                    {{ __('Kelola PO & Produksi') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.tickets')" :active="request()->routeIs('admin.tickets*')">
                    {{ __('Tiket Komplain') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.tenders')" :active="request()->routeIs('admin.tenders*')">
                    {{ __('Tender Bahan Baku') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.articles')" :active="request()->routeIs('admin.articles*')">
                    {{ __('Kelola Artikel') }}
                </x-responsive-nav-link>
            @elseif(Auth::user()->user_type === 'supplier')
                <x-responsive-nav-link :href="route('supplier.tenders')" :active="request()->routeIs('supplier.tenders*')">
                    {{ __('Tender Aktif') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('supplier.bids')" :active="request()->routeIs('supplier.bids*')">
                    {{ __('Penawaran Saya') }}
                </x-responsive-nav-link>
            @else
                <x-responsive-nav-link :href="route('client.rfqs.create')" :active="request()->routeIs('client.rfqs.create')">
                    {{ __('Mulai RFQ Baru') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('client.rfqs')" :active="request()->routeIs('client.rfqs')">
                    {{ __('RFQ Saya') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('client.orders')" :active="request()->routeIs('client.orders*')">
                    {{ __('Order & PO Saya') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('client.tickets')" :active="request()->routeIs('client.tickets*')">
                    {{ __('Komplain & Chat') }}
                </x-responsive-nav-link>
            @endif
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
