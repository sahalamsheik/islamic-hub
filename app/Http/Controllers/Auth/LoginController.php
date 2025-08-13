<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Approval check
            if (($user->role === 'Admin' || $user->role === 'Imam') && !$user->is_approved) {
                Auth::logout();
                return back()->withErrors(['Your account is pending approval.']);
            }

            // Role-based redirect
            if ($user->isAdmin()) {
                return redirect('/admin/dashboard');
            } elseif ($user->isImam()) {
                return redirect('/imam/dashboard');
            } else {
                return redirect('/user/dashboard');
            }
        }

        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ]);
    }
}
