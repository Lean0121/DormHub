<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\BoardingHouse;
use App\Models\Room;
use App\Models\Reservation;
use App\Models\Payment;

class AdminController extends Controller
{
    /**
     * Display the main admin dashboard with statistics.
     */
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalAdmins = User::where('role', 'admin')->count();
        $totalOwners = User::where('role', 'owner')->count();
        $totalTenants = User::where('role', 'tenant')->count();
        $pendingCount = User::where('is_approved', 0)->count();
        $approvedCount = User::where('is_approved', 1)->count();
        
        $totalBoardingHouses = BoardingHouse::count();
        $totalRooms = Room::count();
        $totalReservations = Reservation::count();
        $totalPayments = Payment::count();
        
        // Get monthly registration data for the last 6 months
        $monthlyUsers = User::where('is_approved', 1)
            ->whereDate('created_at', '>=', now()->subMonths(6))
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as count')
            ->groupBy('month')
            ->get();

        return view('admin.index', compact(
            'totalUsers',
            'totalAdmins',
            'totalOwners',
            'totalTenants',
            'pendingCount',
            'approvedCount',
            'totalBoardingHouses',
            'totalRooms',
            'totalReservations',
            'totalPayments',
            'monthlyUsers'
        ));
    }

    /**
     * Display a list of pending users for approval.
     */
    public function manageUsers()
    {
        $pendingUsers = User::where('is_approved', 0)->get();
        $approvedUsers = User::where('is_approved', 1)->get();

        return view('admin.manage-users', compact('pendingUsers', 'approvedUsers'));
    }

    /**
     * Approve the user account.
     */
    public function approve($user_id)
    {
        $user = User::findOrFail($user_id);

        $user->is_approved = 1;
        $user->save();

        return redirect()->back()->with('success', "User {$user->name} has been approved successfully.");
    }

    /**
     * Reject the user account.
     */
    public function reject($user_id)
    {
        $user = User::findOrFail($user_id);
        $userName = $user->name;

        $user->delete();

        return redirect()->back()->with('success', "User {$userName} has been rejected and removed.");
    }
}

