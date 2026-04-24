<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function showAdminLoginForm()
    {
        return view('auth.login-admin');
    }

    public function loginStudent(Request $request)
    {
        $request->validate([
            'nis' => ['required', 'string'],
            'password' => ['required'],
        ]);

        // Find the student by NIS
        $student = \App\Models\Student::where('nis', $request->nis)->first();

        if ($student) {
            $user = $student->user;
            if ($user && Auth::attempt(['email' => $user->email, 'password' => $request->password], $request->boolean('remember'))) {
                $request->session()->regenerate();
                return redirect()->intended('/student/dashboard');
            }
        }

        return back()->withErrors([
            'nis' => 'The provided NIS or password does not match our records.',
        ])->onlyInput('nis');
    }

    public function loginAdmin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();
            
            // Check if user is admin or staff
            if ($user->isAdmin()) {
                $request->session()->regenerate();
                return redirect()->intended('/admin/dashboard');
            } elseif ($user->isStaff()) {
                $request->session()->regenerate();
                return redirect()->intended('/staff/dashboard');
            }

            // If a student tries to login here, log them out and redirect back
            Auth::logout();
            return back()->withErrors([
                'email' => 'Access denied. Students must use the student login portal.',
            ])->onlyInput('email');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
