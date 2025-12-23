<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        return view('landing', ['title' => 'TugasKU']);
    }

    public function login()
    {
        return view('auth.login', ['title' => 'Login']);
    }
}
