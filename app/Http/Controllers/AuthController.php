<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            $user = Auth::user();

            if (in_array($user->id, [1, 2])) {
                // return redirect()->route('surveyList');
                return redirect()->route('dashboard.campaign');
            }

            return redirect()->route('new-dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            if (in_array($user->id, [1, 2])) {
                return redirect()->route('dashboard.campaign');
                // return redirect()->route('dashboard.campaign');
            }
            return redirect()->route('dashboard.campaign');
            // return redirect()->route('new-dashboard');
        }

        return back()->with('error', 'Invalid login credentials');
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
