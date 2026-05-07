<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mood;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ProgressController extends Controller
{
    public function index()
    {
        // All moods for timeline
        $moods = Mood::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        // Group moods by date
        $groupedMoods = $moods->groupBy(function ($mood) {
            return Carbon::parse($mood->created_at)->format('Y-m-d');
        });

        // Weekly moods (last 7 days)
        $weeklyMoods = Mood::where('user_id', Auth::id())
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->get();

        $weeklySummaryMood = null;

        if ($weeklyMoods->count() > 0) {
            $weeklySummaryMood = $weeklyMoods
                ->groupBy('mood')
                ->sortByDesc(fn ($group) => $group->count())
                ->keys()
                ->first();
        }

        return view('progress.index', compact(
            'groupedMoods',
            'weeklySummaryMood'
        ));
    }
}