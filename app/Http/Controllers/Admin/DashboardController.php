<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Feedback;
use App\Models\Meditation;
use App\Models\MeditationContent;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalMeditations = MeditationContent::count();
        $totalFeedbacks = Feedback::count();

        Cache::put('admin_last_visit', now());
        
        $recentUsers = User::latest()->take(5)->get();
        $recentFeedbacks = Feedback::latest()->take(5)->get();

        return view('admin.dashboard',compact(
            'totalUsers',
            'totalMeditations',
            'totalFeedbacks',
            'recentUsers',
            'recentFeedbacks'
        ));
    }
}
