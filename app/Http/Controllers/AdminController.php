<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
{
    return view('admin.dashboard');
}
    public function manageUsers()
    {
        // Logic to manage users
        return view('admin.manage_users');
    }

    public function settings()
    {
        // Logic for admin settings
        return view('admin.settings');
    }
}
