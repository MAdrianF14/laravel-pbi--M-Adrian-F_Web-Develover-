<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PagesController extends Controller
{
    public function home()
    {
        $nama = "Muhammad Adrian Firmansyah_Web Developer";
        return view('home', compact('nama'));
    }

    public function about()
    {
        return view('about');
    }
}
