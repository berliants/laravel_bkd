<?php

namespace App\Http\Controllers;

use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderByRaw("FIELD(role, 'admin', 'operator', 'user')")->get();
        return view('users.index', ['users' => $users]);
    }
}