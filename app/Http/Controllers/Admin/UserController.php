<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of users
     */
    public function index()
    {
        $this->authorize('admin', User::class);
        
        $users = User::withCount(['properties', 'favorites', 'sentMessages'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        $stats = [
            'total' => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'owners' => User::where('role', 'owner')->count(),
            'tenants' => User::where('role', 'tenant')->count(),
            'verified' => User::where('is_verified', true)->count(),
            'pro_users' => User::where('subscription_status', 'pro')->count(),
        ];
        
        return view('admin.users.index', compact('users', 'stats'));
    }

    /**
     * Display the specified user
     */
    public function show(User $user)
    {
        $this->authorize('admin', User::class);
        
        $user->load(['properties', 'favorites.property', 'sentMessages.property', 'receivedMessages.property']);
        
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified user
     */
    public function edit(User $user)
    {
        $this->authorize('admin', User::class);
        
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified user
     */
    public function update(Request $request, User $user)
    {
        $this->authorize('admin', User::class);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:admin,owner,tenant',
            'subscription_status' => 'required|in:free,pro',
            'is_verified' => 'boolean',
            'bio' => 'nullable|string|max:1000',
        ]);

        $data = $request->all();
        
        // Handle password update if provided
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users.show', $user)
            ->with('success', 'User updated successfully!');
    }

    /**
     * Toggle user verification status
     */
    public function toggleVerification(User $user)
    {
        $this->authorize('admin', User::class);
        
        $user->update(['is_verified' => !$user->is_verified]);
        
        $status = $user->is_verified ? 'verified' : 'unverified';
        
        return back()->with('success', "User {$status} successfully!");
    }

    /**
     * Suspend/Unsuspend user
     */
    public function toggleSuspension(User $user)
    {
        $this->authorize('admin', User::class);
        
        $user->update(['is_suspended' => !$user->is_suspended]);
        
        $status = $user->is_suspended ? 'suspended' : 'activated';
        
        return back()->with('success', "User {$status} successfully!");
    }

    /**
     * Delete user
     */
    public function destroy(User $user)
    {
        $this->authorize('admin', User::class);
        
        // Prevent admin from deleting themselves
        if ($user->id === auth()->id()) {
            return back()->withErrors(['error' => 'You cannot delete your own account!']);
        }
        
        $user->delete();
        
        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully!');
    }
}
