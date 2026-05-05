<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-3xl bg-gradient-to-r from-black to-gray-700 bg-clip-text text-transparent leading-tight">
            {{ __('My Bookings') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 bg-gradient-to-r from-green-50 to-green-100 border-2 border-black text-green-800 p-5 shadow-lg rounded-xl font-semibold">
                    <span class="mr-2">✅</span> {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-2xl rounded-xl border-2 border-black p-6">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gradient-to-r from-black to-gray-800 text-white uppercase text-xs font-black tracking-wider">
                            <th class="p-4">Boarding House</th>
                            <th class="p-4">Room</th>
                            <th class="p-4">Initial Payment</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Payment Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                            <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
                                <td class="p-4 font-bold text-gray-800">{{ $booking->room->house->name }}</td>
                                <td class="p-4 text-gray-700 font-semibold">{{ $booking->room->room_number ?? 'Standard' }}</td>
                                <td class="p-4 font-semibold text-black text-lg">
                                    ₱{{ number_format($booking->advance_amount + $booking->deposit_amount, 2) }}
                                </td>
                                <td class="p-4">
                                    <span class="px-4 py-2 text-xs rounded-lg font-bold uppercase tracking-wide
                                        {{ $booking->status == 'pending' ? 'bg-yellow-100 text-yellow-800 border-2 border-yellow-400' : '' }}
                                        {{ $booking->status == 'approved' ? 'bg-green-100 text-green-800 border-2 border-green-400' : '' }}
                                        {{ $booking->status == 'rejected' ? 'bg-red-100 text-red-800 border-2 border-red-400' : '' }}
                                        {{ $booking->status == 'paid' ? 'bg-blue-100 text-blue-800 border-2 border-blue-400' : '' }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </td>
                                <td class="p-4">
                                    @if($booking->status == 'approved')
                                        <form action="{{ route('tenant.payment.submit', $booking->reservation_id) }}" method="POST" enctype="multipart/form-data" class="bg-gradient-to-br from-gray-50 to-white p-4 rounded-lg border-2 border-black space-y-3">
                                            @csrf
                                            <div>
                                                <label class="block text-[10px] font-black text-black uppercase tracking-wide mb-2">Amount to Pay</label>
                                                <input type="number" name="amount" value="{{ $booking->advance_amount + $booking->deposit_amount }}" readonly class="w-full text-xs border-2 border-black rounded-lg bg-gray-100 cursor-not-allowed font-semibold text-black px-3 py-2">
                                            </div>

                                            <div>
                                                <label class="block text-[10px] font-black text-black uppercase tracking-wide mb-2">Method</label>
                                                <select name="payment_method" class="w-full text-xs border-2 border-black rounded-lg focus:ring-2 focus:ring-black font-semibold px-3 py-2" required>
                                                    <option value="Gcash">Gcash</option>
                                                    <option value="Bank Transfer">Bank Transfer</option>
                                                    <option value="Cash">Cash (Over the counter)</option>
                                                </select>
                                            </div>

                                            <div>
                                                <label class="block text-[10px] font-black text-black uppercase tracking-wide mb-2">Proof of Payment</label>
                                                <input type="file" name="proof_path" class="w-full text-[10px] border-2 border-dashed border-black rounded-lg px-3 py-2 font-semibold" required>
                                            </div>

                                            <button type="submit" class="w-full bg-black hover:bg-gradient-to-r hover:from-black hover:to-gray-800 text-white text-[10px] font-black py-2.5 rounded-lg transition shadow-md uppercase tracking-wider">
                                                Upload Receipt
                                            </button>
                                        </form>
                                    @elseif($booking->status == 'paid' || $booking->status == 'confirmed')
                                        <div class="text-green-700 text-xs font-bold flex items-center bg-green-50 px-3 py-2 rounded-lg border-2 border-green-400">
                                            ✅ Payment Submitted
                                        </div>
                                    @else
                                        <span class="text-gray-600 text-xs italic font-semibold bg-gray-50 px-3 py-2 rounded-lg border-2 border-gray-300 block text-center\">Waiting for approval...</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-8 text-center text-gray-600 font-semibold italic">You haven't made any reservations yet. <a href="{{ route('tenant.dashboard') }}" class="text-black font-black underline hover:text-gray-700\">Explore rooms now</a></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>