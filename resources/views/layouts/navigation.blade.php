<nav x-data="{ open: false }" class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20"> <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="text-2xl font-black tracking-tighter text-black uppercase">
                        Dorm<span class="text-gray-400">Hub</span>
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    @if(Auth::user()->role === 'owner')
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-[11px] font-black uppercase tracking-[0.2em] transition-colors duration-300">
                            {{ __('Home') }}
                        </x-nav-link>
                    @endif

                    @if(Auth::user()->role === 'owner')
                        <x-nav-link :href="route('owner.dashboard')" :active="request()->routeIs('owner.dashboard')" class="text-[11px] font-black uppercase tracking-[0.2em]">
                            {{ __('My Property') }}
                        </x-nav-link>
                        <x-nav-link :href="route('owner.reservations.index')" :active="request()->routeIs('owner.reservations.*')" class="text-[11px] font-black uppercase tracking-[0.2em]">
                            {{ __('Requests') }}
                        </x-nav-link>
                    @endif

                    @if(Auth::user()->role === 'tenant')
                        <x-nav-link :href="route('tenant.dashboard')" :active="request()->routeIs('tenant.dashboard')" class="text-[11px] font-black uppercase tracking-[0.2em]">
                            {{ __('Find a Room') }}
                        </x-nav-link>
                        <x-nav-link :href="route('tenant.bookings')" :active="request()->routeIs('tenant.bookings')" class="text-[11px] font-black uppercase tracking-[0.2em]">
                            {{ __('My Bookings') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 text-black hover:bg-gray-100 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-gray-200">
        <div class="pt-2 pb-3 space-y-1">
            @if(Auth::user()->role === 'owner')
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-[11px] font-black uppercase tracking-widest">
                    {{ __('Home') }}
                </x-responsive-nav-link>
            @endif

            @if(Auth::user()->role === 'owner')
                <x-responsive-nav-link :href="route('owner.dashboard')" :active="request()->routeIs('owner.dashboard')" class="text-[11px] font-black uppercase tracking-widest">
                    {{ __('My Property') }}
                </x-responsive-nav-link>
            @endif

            @if(Auth::user()->role === 'tenant')
                <x-responsive-nav-link :href="route('tenant.dashboard')" :active="request()->routeIs('tenant.dashboard')" class="text-[11px] font-black uppercase tracking-widest">
                    {{ __('Find a Room') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('tenant.bookings')" :active="request()->routeIs('tenant.bookings')" class="text-[11px] font-black uppercase tracking-widest">
                    {{ __('My Bookings') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <div class="pt-4 pb-1 border-t border-gray-200 bg-gray-50">
            <div class="px-4">
                <div class="font-black text-xs uppercase tracking-widest text-black">{{ Auth::user()->name }}</div>
                <div class="font-medium text-[10px] text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" class="text-[10px] uppercase font-bold tracking-widest">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            class="text-[10px] uppercase font-bold tracking-widest text-red-600"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>