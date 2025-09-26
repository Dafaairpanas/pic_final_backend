<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    // 🔘 Lamar pekerjaan
    public function apply(Request $request, Job $job)
    {
        // Cek apakah user sudah melamar
        $alreadyApplied = Application::where('user_id', Auth::id())
                                     ->where('job_id', $job->id)
                                     ->exists();

        if ($alreadyApplied) {
            return response()->json(['message' => 'Sudah melamar pekerjaan ini'], 409);
        }

        $application = Application::create([
            'user_id' => Auth::id(),
            'job_id' => $job->id,
            'cover_letter' => $request->input('cover_letter'),
            'status' => 'pending',
        ]);

        return response()->json(['message' => 'Lamaran berhasil dikirim', 'data' => $application], 201);
    }

    // 📜 Lihat semua pelamar untuk sebuah pekerjaan (oleh pemberi kerja)
    public function jobApplications(Job $job)
    {
        if ($job->user_id !== Auth::id()) {
            return response()->json(['message' => 'Tidak diizinkan'], 403);
        }

        return $job->applications()->with('user')->get();
    }

    // 📁 Lihat lamaran milik user yang login
    public function myApplications()
    {
        return Application::with('job')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();
    }

    // ✅ Terima pelamar
    public function accept(Application $application)
    {
        $job = $application->job;

        if ($job->user_id !== Auth::id()) {
            return response()->json(['message' => 'Tidak diizinkan'], 403);
        }

        $acceptedCount = Application::where('job_id', $job->id)->where('status', 'accepted')->count();

        if ($acceptedCount >= $job->max_workers) {
            return response()->json(['message' => 'Jumlah pekerja sudah penuh'], 422);
        }

        $application->update(['status' => 'accepted']);

        return response()->json(['message' => 'Pelamar diterima']);
    }

    // ❌ Tolak pelamar
    public function reject(Application $application)
    {
        $job = $application->job;

        if ($job->user_id !== Auth::id()) {
            return response()->json(['message' => 'Tidak diizinkan'], 403);
        }

        $application->update(['status' => 'rejected']);

        return response()->json(['message' => 'Pelamar ditolak']);
    }
}
