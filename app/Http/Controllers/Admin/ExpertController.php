<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Http\Controllers\Controller;
use App\Models\Expert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ExpertController extends Controller
{
    /* INDEX */
    public function index()
    {
        $search = request('search');

        $experts = Expert::latest();

        // Search by Title
        if ( $search ) {
            $experts->whereHas('user', function ($user) use ($search) {
                $user->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        // ✅ ADD THIS (status filter)
        if (request('status')) {
            $experts->where('status', request('status'));
        }

        $experts = $experts->get();

        return view('admin.experts.index', compact('experts'));
    }

    /* CREATE */
    public function create()
    {
        return view('admin.experts.create');
    }

    /* STORE */
    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            'name'           => 'required',
            'email'          => 'required|email|unique:users,email',
            'phone'          => 'nullable|digits:10',
            'specialization' => 'required',
            'experience'     => 'required|integer|min:3|max:50',
            'password'       => 'required|min:6',
            'bio'            => 'nullable',
            'profile_image'  => 'required|image|mimes:jpg,jpeg,png',
            'status'         => 'required',
        ]);

        // 1️⃣ Create user account first
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'expert', // Add role column in users table if not exists
        ]);

        // 2️⃣ Handle profile image
        $imageName = null;
        if ( $request->hasFile('profile_image') ) {
            $image = $request->file('profile_image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('expert_images'), $imageName);
        }

        // 3️⃣ Create expert profile linked to user
        Expert::create([
            'user_id'        => $user->id,
            'phone'          => $request->phone,
            'specialization' => $request->specialization,
            'experience'     => $request->experience,
            'bio'            => $request->bio,
            'status'         => $request->status,
            'profile_image'  => $imageName,
        ]);

        return redirect()->route('admin.experts.index')
            ->with('success', 'Expert Added Successfully');
    }


    /* SHOW */
    public function show(Expert $expert)
    {
        return view('admin.experts.show', compact('expert'));
    }

    /* EDIT */
    public function edit(Expert $expert)
    {
        $expert->name = $expert->user->name;
        $expert->email = $expert->user->email;
        return view('admin.experts.edit', compact('expert'));
    }

    /* UPDATE */
    public function update(Request $request, Expert $expert)
    {
        $request->validate([
            'name'           => 'required',
            'email'          => 'required|email|unique:users,email,' . $expert->user->id,
            'phone'          => 'nullable|digits:10',
            'specialization' => 'required',
            'experience'     => 'required|integer|min:3|max:50',
            'password'       => 'nullable|min:6',
            'status'         => 'required',
            'bio'            => 'nullable',
            'profile_image'  => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        $data = [
            'phone'          => $request->phone,
            'specialization' => $request->specialization,
            'experience'     => $request->experience,
            'status'         => $request->status,
            'bio'            => $request->bio,
        ];

        $userdata = [
            'name'  => $request->name,
            'email' => $request->email,
        ];

        /* PASSWORD UPDATE ONLY IF ENTERED */
        if ( $request->filled('password') ) {
            $userdata['password'] = Hash::make($request->password);
        }

        /* IMAGE UPDATE */
        if ( $request->hasFile('profile_image') ) {

            $file = $request->file('profile_image');
            $name = time() . '_' . $file->getClientOriginalName();

            $file->move(public_path('expert_images'), $name);

            $data['profile_image'] = $name;
        }

        //dd($data);
        $expert->user->update($userdata);
        $expert->update($data);

        return redirect()
            ->route('admin.experts.index')
            ->with('success', 'Expert Updated Successfully');
    }


    /* DELETE */
    public function destroy(Expert $expert)
    {
        /* Delete linked user first */
        if ( $expert->user_id ) {
            User::where('id', $expert->user_id)->delete();
        }

        /* Delete expert record */
        $expert->delete();

        return redirect()->route('admin.experts.index')
            ->with('success', 'Expert Deleted Successfully');
    }
}
