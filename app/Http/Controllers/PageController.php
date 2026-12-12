<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }
    
public function fallback()
{
    return response('Page not found.', 404);
}
}
