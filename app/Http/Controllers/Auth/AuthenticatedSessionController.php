<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        // 1. FORCE CHECK: If the email doesn't exist, kill the process right here.
        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return back()->withErrors([
                'email' => 'This email is not registered in the DormHub system.',
            ])->onlyInput('email');
        }

        if (! $user->is_approved) {
            return back()->withErrors([
                'email' => 'Your account is pending admin approval. Please check your email for updates.',
            ])->onlyInput('email');
        }

        $role = trim(strtolower((string) $user->role));
        if (! in_array($role, ['admin', 'owner', 'tenant'], true)) {
            return back()->withErrors([
                'email' => 'Your account role is not allowed to log in here.',
            ])->onlyInput('email');
        }

        if (! Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'The email or password might be incorrect.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        $authenticatedUser = Auth::user();
        if (! $authenticatedUser) {
            Auth::logout();
            return back()->withErrors([
                'email' => 'Login failed. Please try again.',
            ])->onlyInput('email');
        }

        // ... (after successful Auth::attempt and session regenerate)

        $authenticatedUser = Auth::user();
        $authenticatedRole = trim(strtolower((string)$authenticatedUser->role));

        if ($authenticatedRole === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($authenticatedRole === 'owner') {
            return redirect()->route('owner.dashboard');
        } elseif ($authenticatedRole === 'tenant') {
            return redirect()->route('tenant.dashboard');
        }

    // If it reaches here, something is wrong with the role; go to welcome as a fallback
    return redirect('/');
        }
    
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}