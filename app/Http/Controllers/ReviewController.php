<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    // ✅ Simpan review
    public function store(Request $request)
    {
        $validated = $request->validate([
            'job_id' => 'required|exists:jobs,id',
            'reviewee_id' => 'required|exists:users,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]);

        $job = Job::findOrFail($validated['job_id']);

        // Cek apakah job sudah selesai
        if ($job->status !== 'completed') {
            return response()->json(['message' => 'Pekerjaan belum selesai'], 422);
        }

        // Cek apakah user terkait dengan job ini
        $isOwner = $job->user_id === Auth::id();
        $isAcceptedWorker = $job->applications()
            ->where('user_id', Auth::id())
            ->where('status', 'accepted')
            ->exists();

        if (!($isOwner || $isAcceptedWorker)) {
            return response()->json(['message' => 'Kamu tidak terkait dengan pekerjaan ini'], 403);
        }

        // Cek apakah sudah pernah memberi review
        $existing = Review::where('job_id', $job->id)
            ->where('reviewer_id', Auth::id())
            ->where('reviewee_id', $validated['reviewee_id'])
            ->exists();

        if ($existing) {
            return response()->json(['message' => 'Sudah pernah memberi ulasan untuk user ini di job ini'], 409);
        }

        $review = Review::create([
            'job_id' => $job->id,
            'reviewer_id' => Auth::id(),
            'reviewee_id' => $validated['reviewee_id'],
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
        ]);

        return response()->json(['message' => 'Review berhasil disimpan', 'data' => $review], 201);
    }

    // 📄 Lihat semua review milik user tertentu
    public function userReviews($userId)
    {
        $reviews = Review::where('reviewee_id', $userId)->with('reviewer')->latest()->get();
        return response()->json($reviews);
    }
}
