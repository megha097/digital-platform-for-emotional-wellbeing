<?php

namespace App\Http\Controllers\Expert;

use App\Http\Controllers\Controller;
use App\Models\ExpertCourse;
use App\Models\ExpertSession;
use App\Models\ExpertWebinar;
use Illuminate\Support\Facades\Auth;
use App\Models\Expert;

class ExpertDashboardController extends Controller
{
    public function index()
    {
        /* Logged-in user */
        $user = Auth::user();

        /* Get expert record using email */
        $expert = Expert::where('user_id', $user->id)->first();
        $sessions = ExpertSession::where('expert_id', optional($expert)->id)->count();
        $courses = ExpertCourse::where('expert_id', $expert->id)->where('status', 'published')->count();
        $draft_courses = ExpertCourse::where('expert_id', $expert->id)->where('status', 'draft')->count();
        $upcoming_webinar = ExpertWebinar::where('expert_id', $expert->id)
        ->whereDate('date_time', '>=', now())
        ->where('status', 'published')
        ->count();

        return view('expert.dashboard', compact('expert', 'sessions', 'courses', 'draft_courses', 'upcoming_webinar'));
    }
}
