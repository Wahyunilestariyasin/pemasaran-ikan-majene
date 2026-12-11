<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /** Beranda (landing page) khusus guest. Pengguna yang sudah login diarahkan ke dashboard role-nya. */
    public function index()
    {
        if ($user = Auth::user()) {
            return redirect()->route(strtolower($user->role) . '.dashboard');
        }
        return view('home');
    }
}
