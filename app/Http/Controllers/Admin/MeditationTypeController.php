<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MeditationType;

class MeditationTypeController extends Controller
{
    // INDEX
    public function index()
    {
        $types = MeditationType::latest()->get();
        return view('admin.meditation_types.index', compact('types'));
    }

    // CREATE
    public function create()
    {
        return view('admin.meditation_types.create');
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        MeditationType::create([
            'name' => $request->name,
            'description' => $request->description,
            'status' => $request->status
        ]);

        return redirect()
            ->route('meditation-types.index')
            ->with('success', 'Meditation Type Added Successfully');
    }

    // SHOW
    public function show($id)
    {
        $type = MeditationType::findOrFail($id);
        return view('admin.meditation_types.show', compact('type'));
    }

    // EDIT
    public function edit($id)
    {
        $type = MeditationType::findOrFail($id);
        return view('admin.meditation_types.edit', compact('type'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required'
        ]);

        $type = MeditationType::findOrFail($id);

        $type->update([
            'name' => $request->name,
            'description' => $request->description,
            'status' => $request->status
        ]);

        return redirect()
            ->route('meditation-types.index')
            ->with('success', 'Meditation Type Updated Successfully');
    }

    // DELETE
    public function destroy($id)
    {
        $type = MeditationType::findOrFail($id);
        $type->delete();

        return redirect()
            ->route('meditation-types.index')
            ->with('success', 'Meditation Type Deleted Successfully');
    }
}