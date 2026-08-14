<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Authenticate the user
        $request->authenticate();

        // Regenerate the session for security
        $request->session()->regenerate();

        // Get the logged-in user
        $user = Auth::user();

        // Update last login time if the column exists
        if ($user) {
            $user->update([
                'last_login_at' => now(),
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | ALL ROLES USE THE SAME DASHBOARD
        |--------------------------------------------------------------------------
        |
        | Admin, Accounts, Teacher, Student, Parent, etc.
        | will all enter through the same dashboard.
        |
        | The permissions system will determine what each
        | role can see and access.
        |
        */

        return redirect('/dashboard');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        // Invalidate the current session
        $request->session()->invalidate();

        // Generate a new CSRF token
        $request->session()->regenerateToken();

        return redirect('/');
    }
}