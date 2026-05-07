<?php

namespace App\Http\Controllers\Expert;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ExpertWebinar;
use App\Models\Expert;

class WebinarController extends Controller
{
    // List all webinars of logged-in expert
    public function index()
    {
        $expert = Expert::where('user_id', Auth::id())->firstOrFail();
        $webinars = ExpertWebinar::where('expert_id', $expert->id)->latest()->get();
        return view('expert.webinars.index', compact('webinars'));
    }

    // Show create webinar form
    public function create()
    {
        return view('expert.webinars.create');
    }

    // Store new webinar
    public function store(Request $request)
    {
        $expert = Expert::where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date_time' => 'required|date',
            'meeting_link' => 'required|url',
            'status' => 'required|in:draft,published'
        ]);

        ExpertWebinar::create([
            'expert_id' => $expert->id,
            'title' => $request->title,
            'description' => $request->description,
            'date_time' => $request->date_time,
            'meeting_link' => $request->meeting_link,
            'status' => $request->status,
        ]);

        return redirect()->route('expert.webinars.index')->with('success', 'Webinar Created Successfully');
    }

    // Edit webinar
    public function edit($id)
    {
        $webinar = ExpertWebinar::findOrFail($id);
        return view('expert.webinars.edit', compact('webinar'));
    }

    // Update webinar
    public function update(Request $request, $id)
    {
        $webinar = ExpertWebinar::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date_time' => 'required|date',
            'meeting_link' => 'required|url',
            'status' => 'required|in:draft,published'
        ]);

        $webinar->update([
            'title' => $request->title,
            'description' => $request->description,
            'date_time' => $request->date_time,
            'meeting_link' => $request->meeting_link,
            'status' => $request->status,
        ]);

        return redirect()->route('expert.webinars.index')->with('success', 'Webinar Updated Successfully');
    }

    // Delete webinar
    public function destroy($id)
    {
        $webinar = ExpertWebinar::findOrFail($id);
        $webinar->delete();
        return back()->with('success','Webinar Deleted Successfully');
    }
}