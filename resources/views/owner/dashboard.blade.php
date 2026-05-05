<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-black tracking-tight uppercase">
            {{ __('Owner Management') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-[#FAFAFA] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-8 bg-black text-white p-4 shadow-lg flex justify-between items-center">
                    <span class="text-sm font-bold uppercase tracking-widest">{{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" class="text-white hover:text-gray-400">✕</button>
                </div>
            @endif

            @if(!$house)
                <div class="bg-white border-[1px] border-black overflow-hidden shadow-2xl p-12 text-center">
                    <h3 class="text-3xl font-black text-black mb-2 uppercase tracking-tighter">Register Property</h3>
                    <p class="text-gray-400 mb-10 text-sm tracking-wide">Enter your boarding house details to initialize the management suite.</p>
                    
                    <form action="{{ route('owner.house.store') }}" method="POST" class="max-w-lg mx-auto text-left">
                        @csrf
                        <div class="mb-6">
                            <label class="block text-[10px] uppercase tracking-[0.2em] font-black text-gray-400 mb-2">Property Name</label>
                            <input type="text" name="name" class="w-full border-gray-200 focus:border-black focus:ring-0 rounded-none py-3" required placeholder="e.g. DANCEL RESIDENCE">
                        </div>
                        <div class="mb-8">
                            <label class="block text-[10px] uppercase tracking-[0.2em] font-black text-gray-400 mb-2">Official Address</label>
                            <textarea name="address" class="w-full border-gray-200 focus:border-black focus:ring-0 rounded-none py-3" required placeholder="Street, Barangay, Calapan City"></textarea>
                        </div>
                        <button type="submit" class="w-full bg-black hover:bg-gray-900 text-white font-black py-4 uppercase tracking-[0.3em] transition duration-300">
                            Initialize Property
                        </button>
                    </form>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-12">
                    <div class="bg-white border border-gray-200 p-6 transition hover:border-black duration-300">
                        <p class="text-[10px] text-gray-400 font-black uppercase tracking-[0.2em] mb-4">Total Units</p>
                        <div class="flex items-baseline justify-between">
                            <h3 class="text-4xl font-light text-black tracking-tighter">{{ $totalRooms }}</h3>
                            <span class="text-[10px] font-bold text-gray-300">OBJECTS</span>
                        </div>
                    </div>

                    <div class="bg-white border border-gray-200 p-6 transition hover:border-black duration-300">
                        <p class="text-[10px] text-gray-400 font-black uppercase tracking-[0.2em] mb-4">Available Slots</p>
                        <div class="flex items-baseline justify-between">
                            <h3 class="text-4xl font-light text-black tracking-tighter">{{ $availableSlots }}</h3>
                            <span class="text-[10px] font-bold text-gray-300">VACANT</span>
                        </div>
                    </div>

                    <div class="bg-white border border-gray-200 p-6 transition hover:border-black duration-300">
                        <p class="text-[10px] text-gray-400 font-black uppercase tracking-[0.2em] mb-4">Pending Tasks</p>
                        <div class="flex items-baseline justify-between">
                            <h3 class="text-4xl font-light text-black tracking-tighter">{{ $pendingRequests }}</h3>
                            <span class="text-[10px] font-bold text-yellow-500 underline">ACTION REQ</span>
                        </div>
                    </div>

                    <div class="bg-black p-6 shadow-xl">
                        <p class="text-[10px] text-gray-400 font-black uppercase tracking-[0.2em] mb-4">Total Revenue</p>
                        <div class="flex items-baseline justify-between text-white">
                            <h3 class="text-4xl font-light tracking-tighter">₱{{ number_format($totalEarnings, 2) }}</h3>
                            <span class="text-[10px] font-bold text-gray-500 italic text-white">PHP</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-gray-200 shadow-sm">
                    <div class="p-8 border-b border-gray-100 flex justify-between items-end">
                        <div>
                            <h3 class="text-2xl font-black text-black uppercase tracking-tighter leading-none">{{ $house->name }}</h3>
                            <p class="text-xs text-gray-400 mt-2 font-medium tracking-wide">{{ $house->address }}</p>
                        </div>
                        <a href="{{ route('owner.rooms.create') }}" class="bg-black text-white px-8 py-3 text-xs font-black uppercase tracking-[0.2em] hover:bg-gray-800 transition shadow-lg">
                            + Add Room
                        </a>
                    </div>

                    <div class="p-0">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b-2 border-black text-black text-[10px] font-black uppercase tracking-[0.2em]">
                                    <th class="p-6">Room Identifier</th>
                                    <th class="p-6">Monthly Rate</th>
                                    <th class="p-6">Capacity</th>
                                    <th class="p-6">Availability</th>
                                    <th class="p-6 text-center">Controls</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($rooms as $room)
                                    <tr class="hover:bg-gray-50 transition duration-150 group">
                                        <td class="p-6 font-bold text-gray-900">{{ $room->room_number ?? 'Standard' }}</td>
                                        <td class="p-6 text-gray-900 font-medium">₱{{ number_format($room->price, 2) }}</td>
                                        <td class="p-6">
                                            <span class="text-sm font-bold text-black">{{ $room->available_slots }}</span>
                                            <span class="text-gray-300 text-xs">/ {{ $room->capacity }} BEDS</span>
                                        </td>
                                        <td class="p-6">
                                            <span class="px-3 py-1 text-[9px] font-black uppercase tracking-widest border {{ $room->status == 'available' ? 'border-black text-black' : 'border-gray-200 text-gray-300' }}">
                                                {{ $room->status }}
                                            </span>
                                        </td>
                                        <td class="p-6 text-center">
                                            <div class="flex justify-center space-x-6">
                                                <a href="{{ route('owner.rooms.edit', $room->room_id) }}" class="text-[10px] font-black uppercase tracking-widest text-gray-400 hover:text-black hover:underline underline-offset-4">
                                                    Edit
                                                </a>

                                                <form action="{{ route('owner.rooms.destroy', $room->room_id) }}" method="POST" class="inline" onsubmit="return confirm('Confirm deletion? This record will be permanently removed.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-[10px] font-black uppercase tracking-widest text-gray-400 hover:text-red-600 hover:underline underline-offset-4">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="p-20 text-center">
                                            <div class="text-gray-200 font-black text-lg uppercase tracking-[0.4em]">Empty Inventory</div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>