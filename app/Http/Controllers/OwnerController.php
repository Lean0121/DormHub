<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BoardingHouse;
use App\Models\Room;
use App\Models\Reservation;
use App\Models\Payment; // Added Payment Model

class OwnerController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $house = BoardingHouse::where('user_id', $user->user_id)->first();
        
        // Initialize default values
        $rooms = collect();
        $totalRooms = 0;
        $availableSlots = 0;
        $pendingRequests = 0;
        $totalEarnings = 0;

        if ($house) {
            $rooms = Room::where('house_id', $house->house_id)->get();
            
            // 1. Calculate Room Stats
            $totalRooms = $rooms->count();
            $availableSlots = $rooms->sum('available_slots');

            // 2. Count Pending Reservations for this house
            $pendingRequests = \App\Models\Reservation::where('status', 'pending')
                ->whereHas('room', function($q) use ($house) {
                    $q->where('house_id', $house->house_id);
                })->count();

            // 3. Sum Verified Payments (Advance + Deposit)
            $totalEarnings = \App\Models\Payment::where('status', 'verified')
                ->whereHas('reservation.room', function($q) use ($house) {
                    $q->where('house_id', $house->house_id);
                })->sum('amount');
        }

        return view('owner.dashboard', compact(
            'house', 
            'rooms', 
            'totalRooms', 
            'availableSlots', 
            'pendingRequests', 
            'totalEarnings'
        ));
    }

    public function storeHouse(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
        ]);

        $user = auth()->user();

        $existingHouse = BoardingHouse::where('user_id', $user->user_id)->first();
        if ($existingHouse) {
            return redirect()->route('owner.dashboard')->with('error', 'You already have a registered property.');
        }

        BoardingHouse::create([
            'user_id' => $user->user_id,
            'name' => $request->name,
            'address' => $request->address,
        ]);

        return redirect()->route('owner.dashboard')->with('success', 'Property registered successfully!');
    }

    // --- ROOM METHODS ---

    public function createRoom()
    {
        $house = BoardingHouse::where('user_id', auth()->user()->user_id)->first();
        return view('owner.rooms.create', compact('house'));
    }

    public function storeRoom(Request $request)
    {
        $request->validate([
            'room_type' => 'required|in:room,house',
            'room_number' => 'nullable|string|max:50',
            'price' => 'required|numeric',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:available,occupied',
        ]);

        $house = BoardingHouse::where('user_id', auth()->user()->user_id)->first();

        Room::create([
            'house_id' => $house->house_id,
            'room_type' => $request->room_type,
            'room_number' => $request->room_number,
            'price' => $request->price,
            'capacity' => $request->capacity,
            'available_slots' => $request->capacity,
            'status' => $request->status,
            'has_kitchen' => $request->boolean('has_kitchen'),
            'has_cr' => $request->boolean('has_cr'),
            'has_wifi' => $request->boolean('has_wifi'),
            'water_included' => $request->boolean('water_included'),
            'ormeco_included' => $request->boolean('ormeco_included'),
        ]);

        return redirect()->route('owner.dashboard')->with('success', 'Room added successfully!');
    }

    public function editRoom($id)
    {
        $room = Room::findOrFail($id);
        $house = BoardingHouse::where('user_id', auth()->user()->user_id)->first();
        
        if ($room->house_id !== $house->house_id) {
            abort(403);
        }

        return view('owner.rooms.edit', compact('room'));
    }

    public function updateRoom(Request $request, $id)
    {
        $request->validate([
            'room_type' => 'required|in:room,house',
            'room_number' => 'nullable|string|max:50',
            'price' => 'required|numeric',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:available,occupied',
        ]);

        $room = Room::findOrFail($id);
        
        $room->update([
            'room_type' => $request->room_type,
            'room_number' => $request->room_number,
            'price' => $request->price,
            'capacity' => $request->capacity,
            'status' => $request->status,
            'has_kitchen' => $request->boolean('has_kitchen'),
            'has_cr' => $request->boolean('has_cr'),
            'has_wifi' => $request->boolean('has_wifi'),
            'water_included' => $request->boolean('water_included'),
            'ormeco_included' => $request->boolean('ormeco_included'),
        ]);

        return redirect()->route('owner.dashboard')->with('success', 'Room updated successfully!');
    }

    public function destroyRoom($id)
    {
        $room = Room::findOrFail($id);
        $room->delete();

        return redirect()->back()->with('success', 'Room deleted successfully.');
    }

    // --- RESERVATION & PAYMENT METHODS ---

    public function viewReservations()
    {
        $house = BoardingHouse::where('user_id', auth()->user()->user_id)->first();

        if (!$house) {
            return redirect()->route('owner.dashboard')->with('error', 'Register a house first.');
        }

        $reservations = Reservation::whereHas('room', function($query) use ($house) {
            $query->where('house_id', $house->house_id);
        })->with(['room', 'user'])->latest()->get();

        return view('owner.reservations.index', compact('reservations'));
    }

    public function handleReservation($id, $status)
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->status = $status;
        $reservation->save();

        if ($status === 'approved') {
            $room = $reservation->room;
            if ($room->available_slots > 0) {
                $room->decrement('available_slots');
                if ($room->available_slots == 0) {
                    $room->status = 'occupied';
                    $room->save();
                }
            }
        }

        return redirect()->back()->with('success', 'Reservation status updated to ' . $status);
    }

    /**
     * NEW: Verify the tenant's payment proof.
     */
    public function verifyPayment($payment_id)
    {
        $payment = Payment::findOrFail($payment_id);
        
        // 1. Update payment record status
        $payment->update(['status' => 'verified']);

        // 2. Update the related reservation status to 'confirmed'
        $reservation = Reservation::findOrFail($payment->res_id);
        $reservation->update(['status' => 'confirmed']);

        return redirect()->back()->with('success', 'Payment verified! Booking is now confirmed.');
    }
}