<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MeditationContent;
use App\Models\MeditationType;
use Illuminate\Support\Facades\Auth;

class MeditationContentController extends Controller
{
    /**
     * Display listing
     */
    public function index()
    {
        $status = request('status');
        $search = request('search');

        $query = \App\Models\MeditationContent::query()->with(['meditationType']);

        // Filter by Status
        if ($status) {
            $query->where('status', $status);
        }

        // Search by Title
        if ($search) {
            $query->where('title', 'LIKE', "%{$search}%");
        }

        $meditation_contents =
            $query->orderBy('created_at', 'desc')->get();

        return view(
            'admin.meditation_contents.index',
            compact('meditation_contents')
        );
    }

    /**
     * Show create form
     */
    public function create()
    {
        $types = MeditationType::where('status', 'active')->get();
        return view('admin.meditation_contents.create', compact('types'));
    }

    /**
     * Store new content
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required',
            'description' => 'required',
            'steps'       => 'required',
            'duration'    => 'required|integer|min:5|max:60',
            'video_url'   => 'required|url',
            'image'       => 'required|image',
        ]);

        // Image Upload
        $imageName = null;

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('meditation_images'), $imageName);
        }

        MeditationContent::create([
            'created_by'  => Auth::id(),
            'title'       => $request->title,
            'type_id'     => $request->type_id,
            'description' => $request->description,
            'steps'       => $request->steps,
            'duration'    => $request->duration,
            'video_url'   => $request->video_url,
            'image'       => $imageName,
            'status'      => 'active',
        ]);

        return redirect()
            ->route('meditation-contents.index')
            ->with('success', 'Meditation Content Added Successfully');
    }

    public function show($id)
    {
        $meditation_contents = MeditationContent::findOrFail($id);
        return view('admin.meditation_contents.show', compact('meditation_contents'));
    }

    public function toggleStatus($id)
    {
        $content = \App\Models\MeditationContent::findOrFail($id);

        if ($content->status == 'active') {
            $content->status = 'inactive';
        } else {
            $content->status = 'active';
        }

        $content->save();

        return redirect()
            ->route('meditation-contents.index')
            ->with('success', 'Status Updated Successfully');
    }


    /**
     * Show edit form
     */
    public function edit($id)
    {
        $content = MeditationContent::findOrFail($id);
        $types = MeditationType::where('status', 'active')->get();
        return view('admin.meditation_contents.edit', compact('content', 'types'));
    }

    /**
     * Update content
     */
    public function update(Request $request, $id)
    {
        $content = MeditationContent::findOrFail($id);

        $request->validate([
            'title'    => 'required',
            'type_id'     => 'required',
            'duration' => 'required|integer|min:5|max:60',
            'status'   => 'required',
        ]);

        // Image Upload
        if ($request->hasFile('image')) {

            // Delete old image
            if ($content->image && file_exists(public_path('meditation_images/' . $content->image))) {
                unlink(public_path('meditation_images/' . $content->image));
            }

            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('meditation_images'), $imageName);

            $content->image = $imageName;
        }

        // Update Data
        $content->update([
            'title'       => $request->title,
            'type_id'     => $request->type_id,
            'duration'    => $request->duration,
            'video_url'   => $request->video_url,
            'description' => $request->description,
            'steps'       => $request->steps,
            'status'      => $request->status,
        ]);

        return redirect()
            ->route('meditation-contents.index')
            ->with('success', 'Meditation Content Updated Successfully');
    }


    /**
     * Delete content
     */
    public function destroy($id)
    {
        MeditationContent::findOrFail($id)->delete();

        return redirect()
            ->route('meditation-contents.index')
            ->with('success', 'Meditation Deleted Successfully');
    }
}
