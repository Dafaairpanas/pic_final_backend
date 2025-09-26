<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    // 👤 Lihat profil user lain
    public function show(User $user)
    {
        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'bio' => $user->bio,
            'photo' => $user->photo,
            'rating' => $user->rating,
            'email' => $user->email, // boleh dihilangkan kalau private
            'reviews' => $user->reviewsReceived()->with('reviewer')->get(),
        ]);
    }

    // 🛠 Update profil sendiri (opsional)
    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();


        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'bio' => 'nullable|string',
            'photo' => 'nullable|url',
        ]);

        $user->update($validated);

        return response()->json(['message' => 'Profil diperbarui', 'user' => $user]);
    }
}
