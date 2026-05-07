<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mood;
use Illuminate\Support\Facades\Auth;

class MoodController extends Controller
{

    // index()
    // show()
    // edit()
    // update()
    // store()
    // delete()

    // Show all moods (optional - for future)
    public function index()
    {
        $moods = Mood::where('user_id',Auth::id())->latest()->get();
        return view('mood.index',compact('moods'));
    }

    // Show mood form
    public function create(){
        return view('mood.create');
    }

    // Store mood
    public function store(Request $request)
    {
        $request->validate([
            'mood' => 'required|string',
            'note' => 'nullable|string',
        ]);

        Mood::create([
            'user_id' => Auth::id(),
            'mood' => $request->mood,
            'note' => $request->note,
        ]);

        return redirect()->route('mood.create')
        ->with('success', 'Mood saved successfully!');

        // remaining methods future use
        /*public function show(Mood $mood) {}
        public function edit(Mood $mood) {}
        public function update(Request $request,Mood $mood){}
        public function destroy(Mood $mood) {}*/
    }
}
