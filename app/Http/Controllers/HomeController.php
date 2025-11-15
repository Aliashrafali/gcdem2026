<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){
        $title = 'GCDEM 2026';
        return view('home', compact('title'));
    }
}
