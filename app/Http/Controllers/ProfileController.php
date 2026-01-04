<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index() : View
    {
        return view('user.home');
    }

    public function logout() : View
    {
        return view('user.layoutuser');
    }

}