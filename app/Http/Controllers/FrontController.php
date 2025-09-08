<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FrontController extends Controller
{
    // Halaman Home
    public function home()
    {
        return view('frontend.index'); // resources/views/home.blade.php
    }

    // Halaman Blog
    public function blog()
    {
        return view('frontend.blog'); // resources/views/blog.blade.php
    }

    // Halaman Contact
    public function contact()
    {
        return view('frontend.contact'); // resources/views/contact.blade.php
    }
}
