<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\BoardingHouse;

class TenantController extends Controller
{
    /**
     * Display a listing of available rooms for tenants.
     */
    public function index(Request $request)
    {
        // 1. Get all rooms that are 'available'
        // We use 'with' to get the House details (Name, Address) automatically
        $query = Room::with('house')->where('status', 'available');

        // 2. Simple Filter (Optional but great for your IT project)
        if ($request->has('max_price') && $request->max_price != '') {
            $query->where('price', '<=', $request->max_price);
        }

        $rooms = $query->get();

        return view('tenant.dashboard', compact('rooms'));
    }
}