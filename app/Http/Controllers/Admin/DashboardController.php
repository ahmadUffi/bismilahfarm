<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kambing;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total' => Kambing::count(),
            'active' => Kambing::where('is_active', true)->count(),
            'premium' => Kambing::where('is_premium', true)->count(),
        ];

        $recent = Kambing::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent'));
    }
}
