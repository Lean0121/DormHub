<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Reservation;
use App\Models\Payment; // Import the Payment model

class ReservationController extends Controller
{
    /**
     * Show the specific room details and the reservation form.
     */
    public function show($room_id)
    {
        $reservation = Reservation::where('reservation_id', $reservation_id)
        ->where('user_id', auth()->user()->user_id)
        ->firstOrFail();
        
        // Logic for Advance/Deposit (1 month each)
        $advance = $room->price;
        $deposit = $room->price;
        $total_initial = $advance + $deposit;

        return view('tenant.reservations.show', compact('room', 'advance', 'deposit', 'total_initial'));
    }

    /**
     * Store the reservation request.
     */
    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,room_id',
            'move_in_date' => 'required|date|after:today',
        ]);

        Reservation::create([
            'user_id' => auth()->user()->user_id,
            'room_id' => $request->room_id,
            'move_in_date' => $request->move_in_date,
            'status' => 'pending',
            'advance_amount' => $request->advance_amount,
            'deposit_amount' => $request->deposit_amount,
        ]);

        return redirect()->route('tenant.dashboard')->with('success', 'Reservation request sent! Wait for owner approval.');
    }

    /**
     * Display the tenant's specific bookings.
     */
    public function myBookings()
    {
        $bookings = Reservation::with(['room.house'])
            ->where('user_id', auth()->user()->user_id)
            ->latest()
            ->get();

        return view('tenant.bookings.index', compact('bookings'));
    }

    /**
     * Handle the payment submission into the payments table.
     */
    public function submitPayment(Request $request, $reservation_id)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'proof_path' => 'required|image|mimes:jpg,png,jpeg|max:2048',
            'payment_method' => 'required|string',
        ]);

        $reservation = Reservation::findOrFail($reservation_id);

        if ($request->hasFile('proof_path')) {
            // Handle file upload
            $file = $request->file('proof_path');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/payments'), $filename);

            // Create record in payments table
            Payment::create([
                'res_id' => $reservation->reservation_id, // Links to reservations table
                'amount' => $request->amount,
                'proof_path' => $filename,
                'status' => 'pending', // Payment is pending owner verification
                'payment_date' => now(),
                'payment_type' => 'Advance and Deposit',
                'payment_method' => $request->payment_method,
            ]);

            // Update the reservation status to 'paid'
            $reservation->update(['status' => 'paid']);

            return redirect()->back()->with('success', 'Payment proof submitted! Please wait for owner verification.');
        }

        return redirect()->back()->with('error', 'Failed to upload payment proof.');
    }
}