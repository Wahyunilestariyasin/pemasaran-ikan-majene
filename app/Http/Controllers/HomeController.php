<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /** Beranda */
    public function index()
    {
        if ($user = Auth::user()) {
            return redirect()->route(strtolower($user->role) . '.dashboard');
        }

        return view('home');
    }

    /** Halaman pemilihan peran */
    public function pilihPeran()
    {
        if ($user = Auth::user()) {
            return redirect()->route(strtolower($user->role) . '.dashboard');
        }

        return view('pilih-peran');
    }

    public function pilihLogin()
    {
        if ($user = Auth::user()) {
            return redirect()->route(strtolower($user->role) . '.dashboard');
        }

        return view('pilih-login');
    }

}
