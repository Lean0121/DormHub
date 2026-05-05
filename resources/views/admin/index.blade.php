<x-admin-layout>
    <div class="mb-8">
        <h1 class="text-3xl font-black uppercase tracking-tighter">Dashboard</h1>
        <p class="text-gray-500 text-sm mt-1">System Overview & Statistics</p>
    </div>

    <!-- Key Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Users Card -->
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold uppercase tracking-wider">Total Users</p>
                    <h3 class="text-3xl font-black mt-2">{{ $totalUsers }}</h3>
                </div>
                <div class="text-blue-500 text-3xl">👥</div>
            </div>
        </div>

        <!-- Pending Approvals Card -->
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold uppercase tracking-wider">Pending</p>
                    <h3 class="text-3xl font-black mt-2">{{ $pendingCount }}</h3>
                </div>
                <div class="text-yellow-500 text-3xl">⏳</div>
            </div>
            <a href="{{ route('admin.manage-users') }}" class="text-blue-600 text-xs font-semibold mt-3 inline-block hover:underline">
                View Pending →
            </a>
        </div>

        <!-- Approved Users Card -->
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold uppercase tracking-wider">Approved</p>
                    <h3 class="text-3xl font-black mt-2">{{ $approvedCount }}</h3>
                </div>
                <div class="text-green-500 text-3xl">✓</div>
            </div>
        </div>

        <!-- Total Properties Card -->
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold uppercase tracking-wider">Properties</p>
                    <h3 class="text-3xl font-black mt-2">{{ $totalBoardingHouses }}</h3>
                </div>
                <div class="text-purple-500 text-3xl">🏠</div>
            </div>
        </div>
    </div>

    <!-- User Breakdown & Details -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- User Type Distribution -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold mb-6 uppercase tracking-wider">User Distribution</h2>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-red-500 rounded-full mr-3"></div>
                        <span class="text-gray-700 font-semibold">Admin</span>
                    </div>
                    <span class="text-2xl font-black">{{ $totalAdmins }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-purple-500 rounded-full mr-3"></div>
                        <span class="text-gray-700 font-semibold">Owners</span>
                    </div>
                    <span class="text-2xl font-black">{{ $totalOwners }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                        <span class="text-gray-700 font-semibold">Tenants</span>
                    </div>
                    <span class="text-2xl font-black">{{ $totalTenants }}</span>
                </div>
            </div>
        </div>

        <!-- System Activity -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold mb-6 uppercase tracking-wider">System Activity</h2>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-orange-500 rounded-full mr-3"></div>
                        <span class="text-gray-700 font-semibold">Rooms</span>
                    </div>
                    <span class="text-2xl font-black">{{ $totalRooms }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                        <span class="text-gray-700 font-semibold">Reservations</span>
                    </div>
                    <span class="text-2xl font-black">{{ $totalReservations }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-indigo-500 rounded-full mr-3"></div>
                        <span class="text-gray-700 font-semibold">Payments</span>
                    </div>
                    <span class="text-2xl font-black">{{ $totalPayments }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Stats Card -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold mb-6 uppercase tracking-wider">Complete Overview</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            <div class="text-center p-4 bg-gray-50 rounded">
                <p class="text-xs text-gray-600 font-semibold uppercase">Admin Users</p>
                <p class="text-2xl font-black text-red-600 mt-2">{{ $totalAdmins }}</p>
            </div>
            <div class="text-center p-4 bg-gray-50 rounded">
                <p class="text-xs text-gray-600 font-semibold uppercase">Owners</p>
                <p class="text-2xl font-black text-purple-600 mt-2">{{ $totalOwners }}</p>
            </div>
            <div class="text-center p-4 bg-gray-50 rounded">
                <p class="text-xs text-gray-600 font-semibold uppercase">Tenants</p>
                <p class="text-2xl font-black text-blue-600 mt-2">{{ $totalTenants }}</p>
            </div>
            <div class="text-center p-4 bg-gray-50 rounded">
                <p class="text-xs text-gray-600 font-semibold uppercase">Properties</p>
                <p class="text-2xl font-black text-purple-600 mt-2">{{ $totalBoardingHouses }}</p>
            </div>
            <div class="text-center p-4 bg-gray-50 rounded">
                <p class="text-xs text-gray-600 font-semibold uppercase">Rooms</p>
                <p class="text-2xl font-black text-orange-600 mt-2">{{ $totalRooms }}</p>
            </div>
            <div class="text-center p-4 bg-gray-50 rounded">
                <p class="text-xs text-gray-600 font-semibold uppercase">Active</p>
                <p class="text-2xl font-black text-green-600 mt-2">{{ $approvedCount }}</p>
            </div>
        </div>
    </div>
</x-admin-layout>
