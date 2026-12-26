<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $name = "Harini";

        return view('home', compact('name'));
    }

    public function about()
    {
        return view('about');
    }
}