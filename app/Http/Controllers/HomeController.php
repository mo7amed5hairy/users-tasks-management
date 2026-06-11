<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $transactions = $user->pointsTransactions()->with('creator')->latest()->take(10)->get();

        $taskStats = [
            'total' => $user->tasks()->count(),
            'completed' => $user->tasks()->where('status', 'completed')->count(),
            'pending' => $user->tasks()->whereIn('status', ['assigned', 'incomplete'])->count(),
        ];

        return view('home', compact('user', 'transactions', 'taskStats'));
    }
}
