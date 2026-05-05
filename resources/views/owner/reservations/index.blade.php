<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-orange-600 leading-tight">
            {{ __('Incoming Reservation Requests') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-t-4 border-orange-500 p-6">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-orange-50 text-orange-600 uppercase text-xs">
                            <th class="p-3">Tenant Name</th>
                            <th class="p-3">Room</th>
                            <th class="p-3">Move-in Date</th>
                            <th class="p-3">Status</th>
                            <th class="p-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reservations as $res)
                            <tr class="border-b">
                                <td class="p-3 font-bold text-gray-700">{{ $res->user->name }}</td>
                                <td class="p-3">{{ $res->room->room_number ?? 'N/A' }}</td>
                                <td class="p-3">{{ \Carbon\Carbon::parse($res->move_in_date)->format('M d, Y') }}</td>
                                <td class="p-3">
                                    <span class="px-2 py-1 text-xs rounded-full font-bold 
                                        {{ $res->status == 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                        {{ $res->status == 'approved' ? 'bg-green-100 text-green-700' : '' }}
                                        {{ $res->status == 'rejected' ? 'bg-red-100 text-red-700' : '' }}">
                                        {{ ucfirst($res->status) }}
                                    </span>
                                </td>
                                <td class="p-3 text-center">
                                    @if($res->status == 'pending')
                                        <div class="flex justify-center space-x-2">
                                            <form action="{{ route('owner.reservations.handle', [$res->reservation_id, 'approved']) }}" method="POST">
                                                @csrf
                                                <button class="bg-green-500 hover:bg-green-600 text-white text-xs px-3 py-1 rounded shadow">Approve</button>
                                            </form>
                                            <form action="{{ route('owner.reservations.handle', [$res->reservation_id, 'rejected']) }}" method="POST">
                                                @csrf
                                                <button class="bg-red-500 hover:bg-red-600 text-white text-xs px-3 py-1 rounded shadow">Reject</button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-gray-400 text-xs italic">Decision made</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-gray-400 italic">No reservation requests yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>