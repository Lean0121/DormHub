<?php
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// 1. PUBLIC ROUTES
Route::get('/', function () {
    return view('welcome');
});

/**
 * 2. UNIVERSAL TRAFFIC CONTROLLER
 * This acts as the secure gatekeeper. If a user is logged in, 
 * it forces them into their specific role-based interface.
 */
Route::get('/dashboard', function () {
    $user = Auth::user();

    // If session exists but no user is found in DB, destroy session and kick out
    if (!$user) {
        Auth::logout();
        return redirect('/login')->with('error', 'Session invalid. Please login again.');
    }

    // Force strict lowercase check to prevent string mismatches
    $role = trim(strtolower($user->role));

    if ($role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($role === 'owner') {
        return redirect()->route('owner.dashboard');
    } elseif ($role === 'tenant') {
        return redirect()->route('tenant.dashboard');
    }

    // IF ROLE IS UNRECOGNIZED: Safety logout
    Auth::logout();
    return redirect('/login')->with('error', 'Your account role is not recognized.');
})->middleware(['auth'])->name('dashboard');


// 3. PROTECTED ROLE-BASED GROUPS
Route::middleware(['auth', 'verified'])->group(function () {

    // --- ADMIN ONLY SECTION ---
    Route::middleware(['admin'])->group(function () {
        Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/admin/manage-users', [AdminController::class, 'manageUsers'])->name('admin.manage-users');
        Route::post('/admin/approve/{user_id}', [AdminController::class, 'approve'])->name('admin.approve');
        Route::post('/admin/reject/{user_id}', [AdminController::class, 'reject'])->name('admin.reject');
    });

    // --- OWNER ONLY SECTION ---
    Route::middleware(['owner'])->group(function () {
        Route::get('/owner/dashboard', [OwnerController::class, 'index'])->name('owner.dashboard');
        Route::post('/owner/house/store', [OwnerController::class, 'storeHouse'])->name('owner.house.store');
        
        // Room Management (Full CRUD)
        Route::get('/owner/rooms/create', [OwnerController::class, 'createRoom'])->name('owner.rooms.create');
        Route::post('/owner/rooms/store', [OwnerController::class, 'storeRoom'])->name('owner.rooms.store');
        Route::get('/owner/rooms/{id}/edit', [OwnerController::class, 'editRoom'])->name('owner.rooms.edit');
        Route::put('/owner/rooms/{id}', [OwnerController::class, 'updateRoom'])->name('owner.rooms.update');
        Route::delete('/owner/rooms/{id}', [OwnerController::class, 'destroyRoom'])->name('owner.rooms.destroy');

        // Reservation & Payment Verification
        Route::get('/owner/reservations', [OwnerController::class, 'viewReservations'])->name('owner.reservations.index');
        Route::post('/owner/reservations/{id}/{status}', [OwnerController::class, 'handleReservation'])->name('owner.reservations.handle');
        Route::post('/owner/payment/{payment_id}/verify', [OwnerController::class, 'verifyPayment'])->name('owner.payment.verify');
    });

    // --- TENANT ONLY SECTION ---
    Route::middleware(['tenant'])->group(function () {
        Route::get('/tenant/dashboard', [TenantController::class, 'index'])
        ->middleware(['auth', 'tenant'])
        ->name('tenant.dashboard');
        Route::get('/tenant/my-bookings', [ReservationController::class, 'myBookings'])->name('tenant.bookings');
        
        // Reservation Process
        Route::get('/reserve/{room_id}', [ReservationController::class, 'show'])->name('reserve.show');
        Route::post('/reserve/confirm', [ReservationController::class, 'store'])->name('reserve.store');
        
        // Payment Submission
        Route::post('/tenant/payment/{reservation_id}', [ReservationController::class, 'submitPayment'])->name('tenant.payment.submit');
    });

    // Profile routes (Shared by all authenticated roles)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';