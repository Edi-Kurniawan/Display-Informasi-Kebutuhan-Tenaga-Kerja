<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DisplayController extends Controller
{
    public function index(Request $request)
    {
        return view('display.index');
    }
}
