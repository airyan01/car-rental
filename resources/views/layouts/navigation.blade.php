<nav x-data="{ open: false }" class="bg-white/80 backdrop-blur-md border-b border-gray-100 shadow-sm">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center group">
                    <a href="{{ auth()->check() ? (auth()->user()->is_admin ? route('admin.dashboard') : route('dashboard')) : route('home') }}" class="flex items-center">
                        <x-application-logo class="block h-10 w-auto fill-current text-indigo-600 transition-transform group-hover:scale-110" />
                        <span class="ml-3 text-2xl font-black tracking-tighter text-gray-900">{{ config('app.name', 'CarRental') }}</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-12 sm:flex">
                    @auth
                        @if(auth()->user()->is_admin)
                            <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" class="text-sm font-bold uppercase tracking-widest transition-all">
                                {{ __('Dashboard') }}
                            </x-nav-link>
                            <x-nav-link :href="route('admin.cars')" :active="request()->routeIs('admin.cars*')" class="text-sm font-bold uppercase tracking-widest transition-all">
                                {{ __('Fleet') }}
                            </x-nav-link>
                            <x-nav-link :href="route('admin.bookings')" :active="request()->routeIs('admin.bookings*')" class="text-sm font-bold uppercase tracking-widest transition-all">
                                {{ __('Bookings') }}
                            </x-nav-link>
                            <div class="h-10 w-px bg-gray-100 self-center mx-2"></div>
                            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 hover:text-indigo-600 border-transparent hover:border-indigo-500">
                                {{ __('Switch to Client View') }}
                            </x-nav-link>
                        @else
                            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-sm font-bold uppercase tracking-widest transition-all">
                                {{ __('Dashboard') }}
                            </x-nav-link>
                            <x-nav-link :href="route('cars.index')" :active="request()->routeIs('cars.*') && !request()->routeIs('bookings.*')" class="text-sm font-bold uppercase tracking-widest transition-all">
                                {{ __('Browse Cars') }}
                            </x-nav-link>
                            <x-nav-link :href="route('bookings.index')" :active="request()->routeIs('bookings.*')" class="text-sm font-bold uppercase tracking-widest transition-all">
                                {{ __('My Bookings') }}
                            </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-4 py-2 border border-transparent text-sm leading-4 font-bold rounded-xl text-gray-700 bg-gray-100/50 hover:bg-gray-100 hover:text-gray-900 focus:outline-none transition ease-in-out duration-150">
                                <div class="w-8 h-8 rounded-full bg-indigo-600 flex items-center justify-center text-white mr-2">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <div>{{ Auth::user()->name }}</div>

                                <div class="ms-2">
                                    <svg class="fill-current h-4 w-4 opacity-50" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('My Profile') }}
                            </x-dropdown-link>

                            <div class="border-t border-gray-100"></div>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();"
                                        class="text-rose-600 font-medium">
                                    {{ __('Sign Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('login') }}" class="text-sm font-bold text-gray-700 hover:text-indigo-600 transition-colors uppercase tracking-widest">Sign In</a>
                        <a href="{{ route('register') }}" class="inline-flex items-center px-6 py-2 bg-indigo-600 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition shadow-lg shadow-indigo-500/30">Join Us</a>
                    </div>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-3 rounded-xl text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none transition duration-150 ease-in-out shadow-sm">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white/95 backdrop-blur-lg">
        <div class="pt-2 pb-3 space-y-1 px-4">
            @auth
                @if(auth()->user()->is_admin)
                    <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" class="rounded-xl font-bold text-indigo-600">
                        {{ __('Admin Dashboard') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.cars')" :active="request()->routeIs('admin.cars*')" class="rounded-xl font-bold">
                        {{ __('Fleet Management') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.bookings')" :active="request()->routeIs('admin.bookings*')" class="rounded-xl font-bold">
                        {{ __('All Bookings') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="rounded-xl font-bold text-gray-400 italic">
                        {{ __('Switch to Client View') }}
                    </x-responsive-nav-link>
                @else
                    <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="rounded-xl font-bold">
                        {{ __('Dashboard') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('cars.index')" :active="request()->routeIs('cars.index')" class="rounded-xl font-bold">
                        {{ __('Browse Cars') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('bookings.index')" :active="request()->routeIs('bookings.*')" class="rounded-xl font-bold">
                        {{ __('My Bookings') }}
                    </x-responsive-nav-link>
                @endif
            @endauth
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-100 px-4 mb-4">
            @auth
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 rounded-full bg-indigo-600 flex items-center justify-center text-white font-bold mr-3 shadow-lg shadow-indigo-500/20">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="font-bold text-base text-gray-900">{{ Auth::user()->name }}</div>
                        <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                    </div>
                </div>

                <div class="space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')" class="rounded-xl">
                        {{ __('My Profile') }}
                    </x-responsive-nav-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                                onclick="event.preventDefault();
                                            this.closest('form').submit();"
                                class="rounded-xl text-rose-600 font-bold">
                            {{ __('Sign Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            @else
                <div class="grid grid-cols-2 gap-4">
                    <a href="{{ route('login') }}" class="flex items-center justify-center px-4 py-3 bg-gray-100 rounded-xl font-bold text-gray-700 tracking-widest text-xs uppercase">Login</a>
                    <a href="{{ route('register') }}" class="flex items-center justify-center px-4 py-3 bg-indigo-600 rounded-xl font-bold text-white tracking-widest text-xs uppercase shadow-lg shadow-indigo-500/20">Register</a>
                </div>
            @endauth
        </div>
    </div>
</nav>
