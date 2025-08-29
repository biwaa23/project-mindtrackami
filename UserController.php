<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{

    // Halaman login user
    public function login()
    {
        return view('user.login');
    }
    public function register()
    {
        return view('user.register');
    }

    // Halaman artikel user
    public function artikel()
    {
        return view('user.artikel');
    }

    // Halaman dashboard user
    public function dashboard()
    {
        return view('user.dashboard');
    }
    public function landing()
    {
        return view('user.landing');
    }
    public function jurnal()
    {
        return view('user.jurnal');
    }
}


