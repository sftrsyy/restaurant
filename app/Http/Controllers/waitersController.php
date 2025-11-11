<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class waitersController extends Controller
{
    public function index()
    {
        return view('waiters.dashboard'); // pastikan kamu punya view ini
    }
}
