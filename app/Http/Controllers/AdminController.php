<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        return "Welcome to the Admin Dashboard!";
    }

    public function profile()
    {
        return "This is the Admin Profile page (no middleware).";
    }
}
