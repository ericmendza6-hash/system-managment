<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class UserManagementController extends Controller
{
    public function index()
    {
      $users = User::orderBy('name')->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([

    'name'=>'required',

    'username'=>'required|unique:users',

    'email'=>'required|email|unique:users',

    'role'=>'required',

    'password'=>'required|min:6',

]);
        User::create([

    'name'=>$request->name,

    'username'=>$request->username,

    'email'=>$request->email,

    'role'=>$request->role,

    'password'=>bcrypt($request->password),

    'status'=>true,

    'password_changed'=>false,

]);

        return redirect()->route('users.index')
            ->with('success', 'User created successfully.');
    }

    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
{
    $request->validate([
        'name' => ['required', 'string', 'max:255'],

        'username' => [
            'required',
            'string',
            'max:255',
            'unique:users,username,' . $user->id,
        ],

        'email' => [
            'required',
            'email',
            'max:255',
            'unique:users,email,' . $user->id,
        ],

        'role' => ['required', 'string'],

        'status' => ['required', 'boolean'],
    ]);


    $user->update([
        'name' => $request->name,
        'username' => $request->username,
        'email' => $request->email,
        'role' => $request->role,
        'status' => $request->status,
    ]);


    return redirect()
        ->route('users.index')
        ->with('success', 'User updated successfully.');
}
    public function destroy(User $user)
    {
        $user->delete();

        return back()->with('success', 'User deleted successfully.');
        
    }
    public function resetPassword(User $user)
{
    return view('admin.users.reset-password', compact('user'));
}

public function saveResetPassword(Request $request, User $user)
{
    $request->validate([
        'password' => 'required|min:6|confirmed',
    ]);

    $user->password = Hash::make($request->password);
    $user->password_changed = false;
    $user->save();

    return redirect()
        ->route('users.index')
        ->with('success', 'Password reset successfully.');
}
}