<?php

namespace App\Http\Controllers;

use App\Models\Guru;

class GuruController extends Controller
{
    public function index()
    {
        $guru = Guru::all();

        return view('portofolio.guru', compact('guru'));
    }
}