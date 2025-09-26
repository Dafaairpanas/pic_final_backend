<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobController extends Controller
{
    // 🔹 Ambil semua pekerjaan
    public function index()
    {
        return Job::with('user')->latest()->get();
    }

    // 🔹 Buat pekerjaan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string',
            'max_workers' => 'required|integer|min:1',
        ]);

        $job = Job::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'description' => $validated['description'],
            'location' => $validated['location'],
            'max_workers' => $validated['max_workers'],
            'status' => 'open',
        ]);

        return response()->json($job, 201);
    }

    // 🔹 Lihat detail pekerjaan
    public function show($id)
    {
        $job = Job::with('user', 'applications')->findOrFail($id);
        return response()->json($job);
    }

    // 🔹 Update pekerjaan
    public function update(Request $request, $id)
    {
        $job = Job::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        $job->update($request->only([
            'title', 'description', 'location', 'max_workers', 'status'
        ]));

        return response()->json($job);
    }

    // 🔹 Hapus pekerjaan
    public function destroy($id)
    {
        $job = Job::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $job->delete();

        return response()->json(['message' => 'Job deleted']);
    }
}
