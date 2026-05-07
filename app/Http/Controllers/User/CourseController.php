<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ExpertCourse;
use App\Models\ExpertSession;
use App\Models\Message;
use App\Models\Expert;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    /* show */
    public function show(Expert $expert)
    {
        $courses = ExpertCourse::withCount(['sessions'])
            ->where('expert_id', $expert->id)
            ->where('status', 'published')
            ->latest()
            ->get();

        return view('user.experts.courses.index', compact('courses'));
    }

    public function detail(ExpertCourse $course)
    {
        $sessions = $course->sessions()->latest()->get();

        return view('user.experts.courses.sessions.index', compact('sessions', 'course'));
    }
}
