<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\MeditationContent;

class GuidedMeditationController extends Controller
{
    public function index()
    {
        // Only active content
        $meditations = MeditationContent::with(['meditationType'])->where('status', 'active')
                        ->latest()
                        ->get();

        return view('user.guided_meditations.index', compact('meditations'));
    }
}