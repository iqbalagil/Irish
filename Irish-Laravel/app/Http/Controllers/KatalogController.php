<?php

namespace App\Http\Controllers;

class KatalogController extends Controller
{
    public function home()
    {
        return view('home.index');
    }

    public function index()
    {
        return view('katalog.index');
    }
}
