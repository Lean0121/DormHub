<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-4xl bg-gradient-to-r from-black to-gray-700 bg-clip-text text-transparent leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gradient-to-br from-white to-gray-50 overflow-hidden shadow-xl sm:rounded-xl border-2 border-black">
                <div class="p-8 text-gray-900 font-semibold text-lg">
                    <div class="flex items-center gap-3">
                        <span class="text-3xl">👋</span>
                        <span>{{ __("Welcome! You're logged in to DormHub.") }}</span>
                    </div>
                    <p class="text-gray-600 mt-4 text-sm">Navigate using the menu above to explore available rooms or manage your bookings.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
