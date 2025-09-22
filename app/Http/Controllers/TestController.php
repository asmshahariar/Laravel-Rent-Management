<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TestController extends Controller
{
    public function checkAuth()
    {
        if (Auth::check()) {
            $user = Auth::user();
            return response()->json([
                'authenticated' => true,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'is_owner' => $user->isOwner(),
                    'is_admin' => $user->isAdmin(),
                    'can_create_property' => $user->can('create', \App\Models\Property::class)
                ]
            ]);
        } else {
            return response()->json([
                'authenticated' => false,
                'message' => 'Not logged in'
            ]);
        }
    }

    public function testPropertyCreation()
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Not authenticated']);
        }

        $user = Auth::user();
        
        try {
            $canCreate = $user->can('create', \App\Models\Property::class);
            return response()->json([
                'user_id' => $user->id,
                'user_role' => $user->role,
                'is_owner' => $user->isOwner(),
                'is_admin' => $user->isAdmin(),
                'can_create_property' => $canCreate,
                'policy_check' => 'PropertyPolicy::create method should return true for owners and admins'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }
}
