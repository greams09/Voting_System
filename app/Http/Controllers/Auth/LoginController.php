<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $cred = $request->validate([
            'email'=>'required',
            'password'=>'required'
        ]);

        if(Auth::attempt($cred)){
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['email'=>'Invalid']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        // Invalidate the session and regenerate CSRF token to avoid 419 errors
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}