<?php

namespace App\Http\Controllers\Expert;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index()
    {
        $expert = Auth::user();

        // Get unique users who messaged this expert
        $conversations = Message::where('expert_id', $expert->id)
            ->with('user')
            ->latest()
            ->get()
            ->unique('user_id')
            ->map(function ($chat) use ($expert) {

                $chat->unread_count = Message::where('expert_id', $expert->id)
                    ->where('user_id', $chat->user_id)
                    ->where('seen_by_expert', false)
                    ->count();

                return $chat;
            });

        return view('expert.messages.index', compact('conversations'));
    }

    public function showExpertChat(User $user)
    {
        $expert = Auth::user();

        // Check if any messages exist between this expert & user
        $exists = Message::where('expert_id', $expert->id)
            ->where('user_id', $user->id)
            ->exists();

        if ( !$exists ) { //no chat data found
            return redirect()->route('expert.messages.index');
        }

        // Mark unseen messages as seen
        Message::where('expert_id', $expert->id)
            ->where('user_id', $user->id)
            ->where('seen_by_expert', false)
            ->update(['seen_by_expert' => true]);

        $messages = Message::where('expert_id', $expert->id)
            ->where('user_id', $user->id)
            ->orderBy('created_at')
            ->get();

        $conversations = Message::where('expert_id', $expert->id)
            ->with('user')
            ->latest()
            ->get()
            ->unique('user_id');

        return view('expert.messages.index', compact('messages', 'conversations', 'user'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'message' => 'required',
            'user_id' => ['required', Rule::exists('users', 'id')->where('role', 'user')],
        ]);

        Message::create([
            'user_id'        => $request->user_id,
            'expert_id'      => Auth::id(),
            'messages'       => $request->message,
            'seen_by_user'   => false,
            'seen_by_expert' => true,
            'sender_type'    => 'expert',
        ]);

        return redirect()
            ->back()
            ->with('success', 'Message send Successfully');
    }
}