<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function loginPage()
    {
        return view('login');
    }

    public function loginAdmin(Request $request)
    {
        if ($request->username === "admin" && $request->password === "admin123") {
            Session::put('role', 'admin');
            return redirect()->route('dashboard');
        }

        return back()->with('error', 'Invalid Admin Credentials');
    }

    public function loginBHW(Request $request)
    {
        if ($request->username === "bhw" && $request->password === "bhw123") {
            Session::put('role', 'bhw');
            return redirect()->route('bhw.dashboard');
        }

        return back()->with('error', 'Invalid BHW Credentials');
    }

    public function logout()
    {
        Session::flush();
        return redirect()->route('login');
    }
}
