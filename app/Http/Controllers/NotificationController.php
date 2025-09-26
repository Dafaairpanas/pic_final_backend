<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    // 📬 Ambil semua notifikasi user
    public function index()
    {
        return Notification::where('user_id', Auth::id())
            ->latest()
            ->get();
    }

    // 📩 Simpan notifikasi (untuk testing manual / admin)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'message' => 'required|string',
            'link' => 'nullable|string',
        ]);

        $notif = Notification::create([
            'user_id' => $validated['user_id'],
            'message' => $validated['message'],
            'link' => $validated['link'] ?? null,
        ]);

        return response()->json($notif, 201);
    }

    // ✅ Tandai sebagai dibaca
    public function markAsRead($id)
    {
        $notif = Notification::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $notif->update(['read_at' => now()]);

        return response()->json(['message' => 'Notifikasi ditandai sebagai dibaca']);
    }
}
