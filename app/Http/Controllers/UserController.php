<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // READ: Show the table of users.
    public function index()
    {
        $users = User::latest()->get();
        return view('users.index', compact('users'));
    }

    // CREATE: Show the blank form.
    public function create()
    {
        return view('users.create');
    }

    // CREATE: Validate and save a new user.
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $data['password'] = Hash::make($data['password']);
        User::create($data);

        return redirect()->route('users.index')
            ->with('success', 'User created successfully.');
    }

    // READ: Show a single user's details.
    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    // UPDATE: Show the form with existing values.
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    // UPDATE: Validate and save the changes.
    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (empty($data['password'])) {
            unset($data['password']); // Keep the existing password.
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        $user->update($data);

        return redirect()->route('users.index')
            ->with('success', 'User updated successfully.');
    }

    // DELETE: Remove the selected record.
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'User deleted successfully.');
    }
}