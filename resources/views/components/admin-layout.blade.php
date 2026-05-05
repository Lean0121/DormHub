<x-app-layout>
    <div class="flex h-screen bg-gray-100">
        <!-- Sidebar -->
        <aside x-data="{ collapsed: false }" class="flex flex-col bg-white border-r-2 border-black shadow-lg transition-all duration-300" :class="collapsed ? 'w-16' : 'w-64'">
            <!-- Collapse Button -->
            <div class="p-4 border-b border-gray-200 flex justify-end">
                <button @click="collapsed = !collapsed" class="text-gray-600 hover:text-black transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="collapsed ? 'M9 5l7 7-7 7' : 'M15 19l-7-7 7-7'"></path>
                    </svg>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-4 py-6 space-y-2">
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-black text-white' : 'text-gray-600 hover:bg-gray-100' }}"
                   :class="collapsed ? 'justify-center' : ''">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"></path>
                    </svg>
                    <span x-show="!collapsed" class="ml-3 text-sm font-medium">Dashboard</span>
                </a>
                <a href="{{ route('admin.manage-users') }}" 
                   class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.manage-users') ? 'bg-black text-white' : 'text-gray-600 hover:bg-gray-100' }}"
                   :class="collapsed ? 'justify-center' : ''">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                    </svg>
                    <span x-show="!collapsed" class="ml-3 text-sm font-medium">Manage Users</span>
                </a>
            </nav>

            <!-- User Profile at Bottom -->
            <div class="p-4 border-t-2 border-black bg-gradient-to-r from-gray-50 to-white">
                <div x-show="!collapsed" class="mb-4">
                    <p class="text-[9px] font-black uppercase tracking-widest text-gray-700 mb-2">{{ ucfirst(Auth::user()->role) }}</p>
                    <h3 class="font-black text-sm text-black truncate">{{ Auth::user()->name }}</h3>
                    <p class="font-medium text-[11px] text-gray-600 truncate">{{ Auth::user()->email }}</p>
                </div>
                
                <div class="space-y-2">
                    <a href="{{ route('profile.edit') }}" 
                       class="flex items-center justify-center w-full bg-black hover:bg-gradient-to-r hover:from-black hover:to-gray-800 text-white py-2.5 rounded-lg font-bold text-[10px] uppercase tracking-wider transition"
                       :class="collapsed ? 'px-2' : 'px-4'">
                        <svg x-show="collapsed" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <span x-show="!collapsed">Edit Profile</span>
                    </a>
                    
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" 
                                onclick="event.preventDefault(); this.closest('form').submit();" 
                                class="flex items-center justify-center w-full bg-red-600 hover:bg-red-700 text-white py-2.5 rounded-lg font-bold text-[10px] uppercase tracking-wider transition"
                                :class="collapsed ? 'px-2' : 'px-4'">
                            <svg x-show="collapsed" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            <span x-show="!collapsed">Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 overflow-auto">
            <div class="p-8">
                @if(session('success'))
                    <div class="mb-6 bg-green-50 border-l-4 border-green-400 p-4 rounded">
                        <p class="text-green-700">{{ session('success') }}</p>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 bg-red-50 border-l-4 border-red-400 p-4 rounded">
                        <p class="text-red-700">{{ session('error') }}</p>
                    </div>
                @endif

                {{ $slot }}
            </div>
        </div>
    </div>
</x-app-layout>
