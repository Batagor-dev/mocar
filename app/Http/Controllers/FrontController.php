<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FrontController extends Controller
{
    // Halaman Home
    public function home()
    {
        return view('frontend.index');
    }

    public function carDetail(){
        return view('frontend.car-detail');
    }

    public function blog()
    {
        return view('frontend.blog');
    }

    public function blogDetail(){
        return view('frontend.blog-detail');
    }

    public function contact()
    {
        return view('frontend.contact');
    }
}
