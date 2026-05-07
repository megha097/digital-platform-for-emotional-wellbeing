<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    /* SHOW */
    public function show(User $user)
    {
        $messages = Message::where('user_id', Auth::id())->where('expert_id', $user->id)->get();

        //user open chat seen by user so badge will be reduce count
        Message::where('user_id', Auth::id())
            ->where('expert_id', $user->id)
            ->where('seen_by_user', false)
            ->update(['seen_by_user' => true]);

        return view('user.messages.index', compact('messages', 'user'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'message'   => 'required',
            'expert_id' => [
                'required',
                Rule::exists('users', 'id')->where(function ($query) {
                    $query->where('role', 'expert');
                }),
            ],
        ]);

        Message::create([
            'user_id'        => Auth::id(),
            'expert_id'      => $request->expert_id,
            'messages'       => $request->message,
            'seen_by_user'   => true,
            'seen_by_expert' => false,
            'sender_type'    => 'user',
        ]);

        return redirect()
            ->back()
            ->with('success', 'Message send Successfully');
    }
}
