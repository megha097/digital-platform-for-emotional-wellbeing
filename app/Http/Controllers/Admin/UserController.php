<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate(5);
        //$users = User::orderBy('id','asc')->get();    
        return view('admin.users.index', compact('users'));
    }
}