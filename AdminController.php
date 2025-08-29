<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
 
    // Halaman home admin
    public function home()
    {
        return view('admin.home');
    }

    // Halaman artikel admin
    public function artikel()
    {
        return view('admin.artikel');
    }

    // Halaman statistik admin
    public function statistik()
    {
        return view('admin.statistik');
    }
}


