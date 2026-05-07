<?php

namespace App\Http\Controllers\Expert;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ExpertSession;
use App\Models\Expert;

class SessionController extends Controller
{
    /**
     * Display Session List
     */
    public function index()
    {
        $expert = Expert::where('user_id', Auth::id())->firstOrFail();

        $sessions = ExpertSession::where('expert_id', $expert->id)->latest()->get();

        return view('expert.sessions.index', compact('sessions'));
    }

    /**
     * Show Create Form
     */
    public function create()
    {
        return view('expert.sessions.create');
    }


    /**
     * Store New Session
     */
    public function store(Request $request)
    {
        $expert = Expert::where('user_id', Auth::id())->firstOrFail();

        // 1️⃣ Validation
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'session_type' => 'required|in:youtube,audio',
            'youtube_link' => 'nullable|url',
            'audio_file' => 'nullable|mimes:mp3,wav,ogg|max:20480'
        ]);

        // 2️⃣ Prepare Data
        $data = new ExpertSession();

        $data->expert_id = $expert->id;
        $data->title = $request->title;
        $data->description = $request->description;
        $data->session_type = $request->session_type;

        // 3️⃣ If YouTube selected
        if ($request->session_type == 'youtube') {
            $data->youtube_link = $request->youtube_link;
        }

        // 4️⃣ If Audio uploaded
        if ($request->session_type == 'audio' && $request->hasFile('audio_file')) {

            $file = $request->file('audio_file');

            $filename = time() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('uploads/sessions/audio'), $filename);

            $data->audio_file = $filename;
        }

        // 5️⃣ Save
        $data->save();


        return redirect()
            ->route('expert.sessions.index')
            ->with('success','Session Added Successfully');
    }

    /**
     * Display Single Session
     */
    public function show($id)
    {
        $session = ExpertSession::findOrFail($id);
        return view('expert.sessions.show', compact('session'));
    }


    /**
     * Show Edit Form
     */
    public function edit($id)
    {
        $session = ExpertSession::findOrFail($id);
        return view('expert.sessions.edit', compact('session'));
    }


    /**
     * Update Session
     */
    public function update(Request $request, $id)
    {
        $session = ExpertSession::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'session_type' => 'required|in:youtube,audio',
            'youtube_link' => 'nullable|url',
            'audio_file' => 'nullable|mimes:mp3,wav'
        ]);

        /* Audio Upload */
        if ($request->hasFile('audio_file')) {

            $audio = $request->file('audio_file');
            $audioName = time().'_'.$audio->getClientOriginalName();

            $audio->move(public_path('expert_audio'), $audioName);

            $session->audio_file = $audioName;
        }

        /* Update */
        $session->update([
            'title' => $request->title,
            'description' => $request->description,
            'session_type' => $request->session_type,
            'youtube_link' => $request->youtube_link,
        ]);

        return redirect()
            ->route('expert.sessions.index')
            ->with('success','Session Updated Successfully');
    }


    /**
     * Delete Session
     */
    public function destroy($id)
    {
        $session = ExpertSession::findOrFail($id);

        $session->delete();

        return back()->with('success','Session Deleted Successfully');
    }
}