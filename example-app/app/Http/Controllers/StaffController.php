<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    public function index()
    {
        $staff = User::orderBy('name')->paginate(15);
        return view('staff.index', compact('staff'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['nullable', 'string', 'max:20'],
            'role' => ['required', Rule::in(['owner', 'staff'])],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
            'active' => true,
        ]);

        ActivityLog::log('Created user account', 'users', $user->id, ['email' => $user->email, 'role' => $user->role]);

        return redirect()->route('staff.index')->with('success', "Staff account for {$user->name} created successfully.");
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'role' => ['required', Rule::in(['owner', 'staff'])],
            'password' => ['nullable', 'string', 'min:6'],
            'active' => ['nullable', 'boolean'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? null;
        $user->role = $validated['role'];
        $user->active = $request->has('active');

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        ActivityLog::log('Updated user account', 'users', $user->id, ['email' => $user->email]);

        return redirect()->route('staff.index')->with('success', "Staff account for {$user->name} updated successfully.");
    }

    public function toggleStatus(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $user->active = !$user->active;
        $user->save();

        $status = $user->active ? 'activated' : 'deactivated';
        ActivityLog::log("User account {$status}", 'users', $user->id);

        return back()->with('success', "Staff account for {$user->name} has been {$status}.");
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $name = $user->name;
        $user->delete();

        ActivityLog::log("Deleted user account '{$name}'", 'users', null, ['name' => $name]);

        return redirect()->route('staff.index')->with('success', "Account for '{$name}' has been permanently deleted.");
    }
}

