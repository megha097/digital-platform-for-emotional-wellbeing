<?php

namespace App\Http\Controllers\Expert;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ExpertCourse;
use App\Models\Expert;
use App\Models\ExpertSession;

class CourseController extends Controller
{
    // List all courses of logged-in expert
    public function index()
    {
        $expert = Expert::where('user_id', Auth::id())->firstOrFail();
        $courses = ExpertCourse::where('expert_id', $expert->id)->latest()->get();
        return view('expert.courses.index', compact('courses'));
    }

    // Show create course form
    public function create()
    {
        $expert = Expert::where('user_id', Auth::id())->firstOrFail();
        $sessions = ExpertSession::where('expert_id', $expert->id)->get();
        return view('expert.courses.create', compact('sessions'));
    }

    // Store new course
    public function store(Request $request)
    {
        $expert = Expert::where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
            'sessions'    => 'nullable|array',
            'sessions.*'  => 'exists:expert_sessions,id',
            'status'      => 'required|in:draft,published',
        ]);

        $coverImage = null;
        if ( $request->hasFile('cover_image') ) {
            $file = $request->file('cover_image');
            $coverImage = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/courses'), $coverImage);
        }

        $course = ExpertCourse::create([
            'expert_id'   => $expert->id,
            'title'       => $request->title,
            'description' => $request->description,
            'cover_image' => $coverImage,
            'status'      => $request->status,
        ]);

        if ( $request->sessions ) {
            $course->sessions()->attach($request->sessions);
        }

        return redirect()->route('expert.courses.index')->with('success', 'Course Created Successfully');
    }

    /**
     * Display single course
     */
    public function show($id)
    {
        $course = ExpertCourse::with('sessions')->findOrFail($id);
        return view('expert.courses.show', compact('course'));
    }

    // Edit course
    public function edit($id)
    {
        $course = ExpertCourse::findOrFail($id);
        $expert = Expert::where('user_id', Auth::id())->firstOrFail();
        $sessions = ExpertSession::where('expert_id', $expert->id)->get();
        $selectedSessions = $course->sessions()->pluck('expert_sessions.id')->toArray();
        return view('expert.courses.edit', compact('course', 'sessions', 'selectedSessions'));
    }

    // Update course
    public function update(Request $request, $id)
    {
        $course = ExpertCourse::findOrFail($id);

        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
            'sessions'    => 'nullable|array',
            'sessions.*'  => 'exists:expert_sessions,id',
            'status'      => 'required|in:draft,published',
        ]);

        if ( $request->hasFile('cover_image') ) {
            $file = $request->file('cover_image');
            $coverImage = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/courses'), $coverImage);
            $course->cover_image = $coverImage;
        }

        $course->update([
            'title'       => $request->title,
            'description' => $request->description,
            'status'      => $request->status,
        ]);

        $course->sessions()->sync($request->sessions ?? []);

        return redirect()->route('expert.courses.index')->with('success', 'Course Updated Successfully');
    }

    // Delete course
    public function destroy($id)
    {
        $course = ExpertCourse::findOrFail($id);
        $course->sessions()->detach();
        $course->delete();
        return back()->with('success', 'Course Deleted Successfully');
    }
}
