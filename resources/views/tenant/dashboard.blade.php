<x-app-layout>
    <div class="flex min-h-screen bg-gray-100">
        <!-- Sidebar -->
        <aside class="w-64 bg-black text-white flex flex-col sticky top-0 h-screen shadow-2xl border-r border-gray-800">
            <!-- Sidebar Header -->
            <div class="p-6">
                <h2 class="text-2xl font-black tracking-tighter uppercase">
                    Space<span class="text-gray-400">Hub</span>
                </h2>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-grow px-4 space-y-2 mt-4">
                <a href="{{ route('tenant.dashboard') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition font-bold text-sm uppercase tracking-widest {{ request()->routeIs('tenant.dashboard') ? 'bg-white text-black' : 'hover:bg-gray-900 text-gray-300' }}">
                    <span class="text-lg">🔍</span> Find Rooms
                </a>
                
                <a href="{{ route('tenant.bookings') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition font-bold text-sm uppercase tracking-widest {{ request()->routeIs('tenant.bookings') ? 'bg-white text-black' : 'hover:bg-gray-900 text-gray-300' }}">
                    <span class="text-lg">📅</span> My Bookings
                </a>
            </nav>

            <!-- Bottom Section: User Info & Logout -->
            <div class="p-4 border-t border-gray-800 bg-neutral-900">
                <div class="flex items-center gap-3 mb-4 px-2">
                    <div class="h-10 w-10 shrink-0 rounded-full bg-white flex items-center justify-center text-black font-black shadow-inner">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-xs font-black uppercase tracking-widest truncate">{{ Auth::user()->name }}</p>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-gray-500">Role: {{ Auth::user()->role }}</p>
                    </div>
                </div>

                <div class="space-y-2">
                    <a href="{{ route('profile.edit') }}" class="block w-full text-center text-[10px] font-black uppercase tracking-widest py-2.5 bg-gray-800 hover:bg-gray-700 rounded-lg transition border border-gray-700">
                        Edit Profile
                    </a>
                    
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-[10px] font-black uppercase tracking-widest py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg transition">
                            Log Out
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="flex-grow">
            <!-- Dynamic Header -->
            <header class="bg-white border-b border-gray-200 px-8 py-6">
                <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                    <h2 class="font-black text-3xl bg-gradient-to-r from-black to-gray-700 bg-clip-text text-transparent leading-tight">
                        {{ __('Find Your Space') }}
                    </h2>
                    
                    <form action="{{ route('tenant.dashboard') }}" method="GET" class="flex items-center gap-2">
                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max Price (₱)" 
                               class="border-2 border-black focus:ring-2 focus:ring-black rounded-lg text-sm px-4 py-2.5 font-semibold text-black placeholder-gray-400">
                        <button type="submit" class="bg-black hover:bg-gray-800 text-white px-6 py-2.5 rounded-lg transition font-bold text-sm uppercase tracking-wider">
                            Filter
                        </button>
                    </form>
                </div>
            </header>

            <!-- Page Content -->
            <div class="p-8">
                @if(session('success'))
                    <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 shadow-sm" role="alert">
                        <p class="font-bold">Success!</p>
                        <p>{{ session('success') }}</p>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @forelse($rooms as $room)
                        <div class="bg-white rounded-xl shadow-md overflow-hidden border-2 border-black hover:shadow-2xl transition duration-300 transform hover:-translate-y-1">
                            <div class="p-5 bg-black text-white">
                                <h3 class="text-lg font-black uppercase tracking-tight">{{ $room->house->name }}</h3>
                                <p class="text-xs text-gray-400 italic mt-1">{{ $room->house->address }}</p>
                            </div>
                            
                            <div class="p-6">
                                <div class="flex justify-between items-center mb-5">
                                    <span class="text-3xl font-black text-black">₱{{ number_format($room->price, 2) }}<span class="text-xs text-gray-500 font-normal">/mo</span></span>
                                    <span class="bg-black text-white text-[10px] px-3 py-1 rounded-full font-bold uppercase tracking-widest">Available</span>
                                </div>
                                
                                <ul class="text-sm text-gray-700 mb-6 space-y-3 border-l-4 border-black pl-4 font-bold">
                                    <li class="flex items-center">
                                        <span class="mr-3">🏠</span> {{ $room->room_number ?? 'Standard Room' }}
                                    </li>
                                    <li class="flex items-center">
                                        <span class="mr-3">👥</span> {{ $room->capacity }} Beds
                                    </li>
                                    <li class="flex items-center">
                                        <span class="mr-3">📍</span> Calapan City
                                    </li>
                                </ul>

                                <a href="{{ route('reserve.show', $room->room_id) }}" class="block text-center bg-black hover:bg-gray-800 text-white font-black py-3 rounded-lg transition uppercase tracking-widest text-xs">
                                    View Details & Reserve
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-20 bg-white rounded-xl shadow-lg border-2 border-dashed border-gray-300">
                            <div class="text-5xl mb-4 text-gray-300">🏠</div>
                            <p class="text-gray-700 text-xl font-black uppercase tracking-tight">No rooms found</p>
                            <p class="text-gray-500 text-sm mb-6">Try adjusting your price filter.</p>
                            <a href="{{ route('tenant.dashboard') }}" class="bg-black text-white px-8 py-3 rounded-lg font-black text-xs uppercase tracking-widest transition">Clear Filters</a>
                        </div>
                    @endforelse
                </div>
            </div>
        </main>
    </div>
</x-app-layout>