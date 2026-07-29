<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    
    public function show(Request $request)
    {
        $user = Auth::guard('api')->user();
        

        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $profile = Profile::firstOrCreate(
            ['user_id' => $user->id],
            [
                'name' => $user->name,
                'email' => $user->email
            ]
        );

        return response()->json($profile, 200);
    }

    
    public function update(Request $request)
{
    
    $user = Auth::guard('api')->user();
    if (!$user) {
        return response()->json(['message' => 'Unauthenticated'], 401);
    }

    
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        'password' => 'nullable|string|min:6',
        'image' => 'nullable|image|max:2048',
    ]);

    
    $profile = $user->profile ?? new Profile(['user_id' => $user->id]);

    
    if ($request->hasFile('image')) {
        if ($profile->image) {
            Storage::disk('public')->delete($profile->image);
        }
        $path = $request->file('image')->store('profiles', 'public');
        $profile->image = $path;
    }

    
    $profile->name = $request->name;
    $profile->email = $request->email;
    $profile->save();

    $user->name = $request->name;
    $user->email = $request->email;
    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }
    $user->save();

    return response()->json([
        'message' => 'Profile updated successfully',
        'image' => $profile->image
    ], 200);
}

}
