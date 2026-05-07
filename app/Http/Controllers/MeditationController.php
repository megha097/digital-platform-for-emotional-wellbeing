<?php

namespace App\Http\Controllers;

use App\Models\Meditation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MeditationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $meditations = Meditation::latest()->get();
        return view('meditation.index', compact('meditations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('meditation.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'description' => 'required|string',
            'duration' => 'required|integer|min:5|max:60',
            'steps' => 'required|string',
            'video_url' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagePath = null;

        // Store uploaded image if exists
        if ($request->hasFile('image')) {
            $imagePath = time() . '.' . $request->image->extension();
            $request->image->move(public_path('meditations'), $imagePath);
        }

        Meditation::create([
            'title' => $request->title,
            'type' => $request->type,
            'description' => $request->description,
            'duration' => $request->duration,
            'steps' => $request->steps,
            'video_url' => $request->video_url,
            'image' => $imagePath,
        ]);

        return redirect()->route('meditation.index')
            ->with('success', 'Meditation added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Meditation $meditation)
    {
        return view('meditation.show', compact('meditation'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Meditation $meditation)
    {
        return view('meditation.edit', compact('meditation'));
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, Meditation $meditation)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'description' => 'required',
            'duration' => 'required|integer|min:5|max:60',
            'steps' => 'required',
            'video_url' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Image Upload
        if ($request->hasFile('image')) {

            // Delete old image
            if ($meditation->image && file_exists(public_path('meditations/' . $meditation->image))) {
                unlink(public_path('meditations/' . $meditation->image));
            }

            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('meditations'), $imageName);

            $meditation->image = $imageName;
        }

        $meditation->update([
            'title' => $request->title,
            'type' => $request->type,
            'description' => $request->description,
            'duration' => $request->duration,
            'steps' => $request->steps,
            'video_url' => $request->video_url,
        ]);

        return redirect()->route('meditation.index')
            ->with('success', 'Meditation updated successfully');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Meditation $meditation)
    {
        if ($meditation->image) {
            Storage::disk('public')->delete($meditation->image);
        }

        $meditation->delete();

        return redirect()->route('meditation.index')
            ->with('success', 'Meditation deleted successfully');
    }
}