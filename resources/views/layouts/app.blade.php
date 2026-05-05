@php
    // Refresh authenticated user to ensure latest role and data
    $currentUser = auth()->user();
    if ($currentUser) {
        $currentUser = \App\Models\User::find($currentUser->user_id);
        if ($currentUser) {
            auth()->setUser($currentUser);
        }
    }
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gradient-to-br from-gray-50 via-white to-gray-100">
        <div class="min-h-screen flex flex-col">
            @include('layouts.navigation')

            <div class="flex flex-1">
                <!-- Sidebar for All Users -->
                <aside x-data="{ collapsed: false }" class="hidden lg:flex flex-col bg-white border-r-2 border-black shadow-lg transition-all duration-300" :class="collapsed ? 'w-16' : 'w-64'">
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
                        @if(Auth::user()->role === 'admin')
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
                        @elseif(Auth::user()->role === 'owner')
                            <a href="{{ route('owner.dashboard') }}" 
                               class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('owner.dashboard') ? 'bg-black text-white' : 'text-gray-600 hover:bg-gray-100' }}"
                               :class="collapsed ? 'justify-center' : ''">
                                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                </svg>
                                <span x-show="!collapsed" class="ml-3 text-sm font-medium">My Property</span>
                            </a>
                            <a href="{{ route('owner.reservations.index') }}" 
                               class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('owner.reservations.*') ? 'bg-black text-white' : 'text-gray-600 hover:bg-gray-100' }}"
                               :class="collapsed ? 'justify-center' : ''">
                                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <span x-show="!collapsed" class="ml-3 text-sm font-medium">Requests</span>
                            </a>
                        @elseif(Auth::user()->role === 'tenant')
                            <a href="{{ route('tenant.dashboard') }}" 
                               class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('tenant.dashboard') ? 'bg-black text-white' : 'text-gray-600 hover:bg-gray-100' }}"
                               :class="collapsed ? 'justify-center' : ''">
                                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                <span x-show="!collapsed" class="ml-3 text-sm font-medium">Find a Room</span>
                            </a>
                            <a href="{{ route('tenant.bookings') }}" 
                               class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('tenant.bookings') ? 'bg-black text-white' : 'text-gray-600 hover:bg-gray-100' }}"
                               :class="collapsed ? 'justify-center' : ''">
                                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 4v10a2 2 0 002 2h4a2 2 0 002-2V11M9 11h6"></path>
                                </svg>
                                <span x-show="!collapsed" class="ml-3 text-sm font-medium">My Bookings</span>
                            </a>
                        @endif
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
                <div class="flex-1">
                    @isset($header)
                        <header class="bg-white border-b-2 border-black shadow-lg">
                            <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8 border-l-8 border-black">
                                <h2 class="text-4xl font-black text-black tracking-tight">
                                    {{ $header }}
                                </h2>
                            </div>
                        </header>
                    @endisset

                    <main class="py-10 bg-gradient-to-b from-transparent to-gray-50">
                        {{ $slot }}
                    </main>
                </div>
            </div>
        </div>
    </body>
</html>
