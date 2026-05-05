<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-3xl bg-gradient-to-r from-black to-gray-700 bg-clip-text text-transparent leading-tight uppercase">
            Confirm Your Reservation
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-2xl rounded-xl border-2 border-black">
                <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                    
                    <div>
                        <h3 class="text-2xl font-black text-black mb-6 uppercase tracking-wider">Unit Summary</h3>
                        <div class="bg-gradient-to-br from-gray-50 to-white p-6 rounded-lg border-2 border-black">
                            <p class="text-2xl font-black text-black">{{ $room->house->name }}</p>
                            <p class="text-sm text-gray-600 mb-4 font-semibold">{{ $room->house->address }}</p>
                            <hr class="border-black border-2 mb-4">
                            <div class="space-y-2">
                                <p class="text-sm font-semibold"><strong>Room:</strong> {{ $room->room_number ?? 'Standard' }}</p>
                                <p class="text-lg font-black text-black"><strong>Monthly Rent:</strong> ₱{{ number_format($room->price, 2) }}</p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-2xl font-black text-black mb-6 uppercase tracking-wider">Initial Payment</h3>
                        <div class="space-y-3 mb-8 bg-gradient-to-br from-gray-50 to-white p-6 rounded-lg border-2 border-black">
                            <div class="flex justify-between text-gray-700 font-semibold">
                                <span>1 Month Advance</span>
                                <span class="font-black">₱{{ number_format($advance, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-gray-700 font-semibold">
                                <span>Security Deposit</span>
                                <span class="font-black">₱{{ number_format($deposit, 2) }}</span>
                            </div>
                            <div class="flex justify-between font-black text-xl text-black border-t-2 border-black pt-3 bg-gradient-to-r from-gray-200 to-gray-100 p-2 rounded">
                                <span>Total to Move-in</span>
                                <span>₱{{ number_format($total_initial, 2) }}</span>
                            </div>
                        </div>

                        <form action="{{ route('reserve.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="room_id" value="{{ $room->room_id }}">
                            <input type="hidden" name="advance_amount" value="{{ $advance }}">
                            <input type="hidden" name="deposit_amount" value="{{ $deposit }}">

                            <div class="mb-6">
                                <label class="block text-sm font-black text-black mb-3 uppercase tracking-wide">Target Move-in Date</label>
                                <input type="date" name="move_in_date" required class="w-full border-2 border-black rounded-lg px-4 py-3 font-semibold focus:ring-2 focus:ring-black focus:border-black">
                            </div>

                            <button type="submit" class="w-full bg-black hover:bg-gradient-to-r hover:from-black hover:to-gray-800 text-white font-black py-3.5 rounded-lg shadow-lg transition transform hover:scale-105 uppercase tracking-wider text-sm">
                                Submit Reservation Request
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>