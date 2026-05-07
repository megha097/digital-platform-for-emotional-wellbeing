<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Expert;
use Illuminate\Support\Facades\Auth;

class ExpertController extends Controller
{
    /* INDEX */
    public function index()
    {
        $userId = Auth::id();

        $experts = Expert::query()
            ->whereHas('user')
            ->where('status', 'active')
            ->latest()
            ->get()
            ->map(function ($expert) use ($userId) {

                $expert->unread_count = Message::where('user_id', $userId)
                    ->where('expert_id', $expert->user_id)
                    ->where('seen_by_user', false)
                    ->count();

                return $expert;
            });

        return view('user.experts.index', compact('experts'));
    }

    public function webinars($expertId)
    {
        $expert = Expert::with(['webinars' => function ($query) {
            $query->where('status', 'published')
                ->orderBy('date_time');
        }])->findOrFail($expertId);

        $now = now()->utc();

        foreach ($expert->webinars as $webinar) {

            $startTime = $webinar->date_time->utc();

            $joinStart = $startTime->copy()->subMinutes(30);
            $joinEnd = $startTime->copy()->addMinutes(30);

            // Flags for Blade
            $webinar->can_join = $now->between($joinStart, $joinEnd);
            $webinar->is_upcoming = $now->lessThan($joinStart);
            $webinar->is_ended = $now->greaterThan($joinEnd);
        }

        return view('user.experts.webinars.index', compact('expert'));
    }
}
