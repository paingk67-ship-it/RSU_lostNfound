<?php

namespace App\Http\Controllers;

class StudentController extends Controller
{
    // ---------- Student dashboard (Figure 1.4) ----------
    public function dashboard()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $stats = [
            'total' => $user->items()->count(),
            'open' => $user->items()->where('status', 'open')->count(),
            'resolved' => $user->items()->where('status', 'resolved')->count(),
        ];

        return view('student.dashboard', compact('user', 'stats'));
    }

    // ---------- My Reports table (Figure 1.5) ----------
    public function myReports()
    {
        $items = auth()->user()->items()->latest()->get();

        return view('student.my-reports', compact('items'));
    }
}
