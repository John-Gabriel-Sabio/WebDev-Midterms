<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


class SampleController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function showId($id)
    {
        return "User Page";
    }

    public function edit($id)
    {
        return view('user.edit', ['studentid' => $id]);
    }
}
