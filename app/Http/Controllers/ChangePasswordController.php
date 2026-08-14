<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ChangePasswordController extends Controller
{
    public function index()
    {
        return view('auth.change-password');
    }

    public function update(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {

            return back()->with('error', 'Current password is incorrect.');

        }

        $user->password = Hash::make($request->password);

        $user->password_changed = true;

        $user->save();

      $user = auth()->user();

if ($user->role == 'admin') {
    return redirect('/admin')->with('success', 'Password changed successfully.');
}

if ($user->role == 'teacher') {
    return redirect('/teacher')->with('success', 'Password changed successfully.');
}

if ($user->role == 'student') {
    return redirect('/student')->with('success', 'Password changed successfully.');
}

if ($user->role == 'parent') {
    return redirect('/parent')->with('success', 'Password changed successfully.');
}

return redirect('/')->with('success', 'Password changed successfully.');
    }
}