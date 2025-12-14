<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ShowMessageController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
       return "This is a message from the Single Action Controller!";
    }
}
