<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use App\Models\PointsTransaction;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('status', 'active')->count(),
            'total_points' => User::sum('points'),
            'recent_transactions' => PointsTransaction::count(),
            'total_tasks' => Task::count(),
            'completed_tasks' => Task::where('status', 'completed')->count(),
            'pending_tasks' => Task::whereIn('status', ['assigned', 'incomplete'])->count(),
        ];

        $recent_users = User::latest()->take(5)->get();
        $top_users = User::where('role', '!=', 'admin')->orderBy('points', 'desc')->take(5)->get();
        $recent_transactions = PointsTransaction::with('user', 'creator')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_users', 'top_users', 'recent_transactions'));
    }
}
