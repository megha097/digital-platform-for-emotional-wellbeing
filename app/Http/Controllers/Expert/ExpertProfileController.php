<?php

namespace App\Http\Controllers\Expert;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Expert;

class ExpertProfileController extends Controller
{
    /**
     * Show Expert Profile Edit Form
     */
    public function edit()
    {
        // Logged in user
        $user = Auth::user();

        // Get expert data using email match
        $expert = Expert::where('user_id', $user->id)->firstOrFail();

        return view('expert.profile.edit', compact('expert'));
    }

    /**
     * Update Expert Profile
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $expert = Expert::where('user_id', $user->id)->firstOrFail();

        $request->validate([
            'name' => 'required',
            'phone' => 'nullable',
            'specialization' => 'required',
            'experience' => 'required|integer|min:0|max:80',
            'bio' => 'nullable',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png'
        ]);

        // Image upload
        if ($request->hasFile('profile_image')) {

            $image = $request->file('profile_image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('expert_images'), $imageName);

            $expert->profile_image = $imageName;
        }

        // Update data
        $expert->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'specialization' => $request->specialization,
            'experience' => $request->experience,
            'bio' => $request->bio,
        ]);

        return redirect()
            ->route('expert.profile.edit')
            ->with('success', 'Profile Updated Successfully');
    }
}