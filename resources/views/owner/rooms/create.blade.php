<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-orange-600 leading-tight uppercase">
            {{ __('Add New Room') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg rounded-lg border-t-8 border-orange-500">
                <div class="p-8">
                    <form action="{{ route('owner.rooms.store') }}" method="POST">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="mb-4">
                                <label class="block text-gray-700 font-bold mb-2">Type</label>
                                <select name="room_type" required class="w-full border-gray-300 focus:border-orange-500 rounded-md shadow-sm">
                                    <option value="room" {{ old('room_type') === 'room' ? 'selected' : '' }}>Room Only</option>
                                    <option value="house" {{ old('room_type') === 'house' ? 'selected' : '' }}>House</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="block text-gray-700 font-bold mb-2">Room Number/Name</label>
                                <input type="text" name="room_number" value="{{ old('room_number') }}"
                                       class="w-full border-gray-300 focus:border-orange-500 rounded-md shadow-sm" placeholder="e.g. Room 101">
                            </div>

                            <div class="mb-4">
                                <label class="block text-gray-700 font-bold mb-2">Monthly Price (PHP)</label>
                                <input type="number" name="price" step="0.01" value="{{ old('price') }}" required
                                       class="w-full border-gray-300 focus:border-orange-500 rounded-md shadow-sm" placeholder="e.g. 7500.00">
                            </div>

                            <div class="mb-4">
                                <label class="block text-gray-700 font-bold mb-2">Capacity (Beds)</label>
                                <input type="number" name="capacity" value="{{ old('capacity') }}" required
                                       class="w-full border-gray-300 focus:border-orange-500 rounded-md shadow-sm" placeholder="e.g. 4">
                            </div>

                            <div class="mb-4">
                                <label class="block text-gray-700 font-bold mb-2">Availability Status</label>
                                <select name="status" class="w-full border-gray-300 focus:border-orange-500 rounded-md shadow-sm">
                                    <option value="available" {{ old('status') === 'available' ? 'selected' : '' }}>Available</option>
                                    <option value="occupied" {{ old('status') === 'occupied' ? 'selected' : '' }}>Occupied</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                            <div class="mb-4">
                                <p class="block text-gray-700 font-bold mb-2">Included Features</p>
                                <div class="space-y-2">
                                    <label class="inline-flex items-center gap-3">
                                        <input type="checkbox" name="has_kitchen" value="1" {{ old('has_kitchen') ? 'checked' : '' }} class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                                        <span class="text-gray-700">Kitchen</span>
                                    </label>
                                    <label class="inline-flex items-center gap-3">
                                        <input type="checkbox" name="has_cr" value="1" {{ old('has_cr') ? 'checked' : '' }} class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                                        <span class="text-gray-700">CR / Bathroom</span>
                                    </label>
                                    <label class="inline-flex items-center gap-3">
                                        <input type="checkbox" name="has_wifi" value="1" {{ old('has_wifi') ? 'checked' : '' }} class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                                        <span class="text-gray-700">WiFi</span>
                                    </label>
                                </div>
                            </div>

                            <div class="mb-4">
                                <p class="block text-gray-700 font-bold mb-2">Utility Billing</p>
                                <div class="space-y-2">
                                    <label class="inline-flex items-center gap-3">
                                        <input type="checkbox" name="water_included" value="1" {{ old('water_included') ? 'checked' : '' }} class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                                        <span class="text-gray-700">Water bill included in monthly price</span>
                                    </label>
                                    <label class="inline-flex items-center gap-3">
                                        <input type="checkbox" name="ormeco_included" value="1" {{ old('ormeco_included') ? 'checked' : '' }} class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                                        <span class="text-gray-700">Ormeco bill included in monthly price</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end items-center mt-8 space-x-4">
                            <a href="{{ route('owner.dashboard') }}" class="text-gray-600 hover:text-orange-600">Cancel</a>
                            <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 px-8 rounded-full shadow-md">
                                Create Room
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
