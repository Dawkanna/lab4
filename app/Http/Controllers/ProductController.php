<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = [
            ['name' => 'iPhone 15', 'price' => 1200],
            ['name' => 'Samsung Galaxy S24', 'price' => 999],
            ['name' => 'MacBook Air M3', 'price' => 1500],
        ];

        return $products;
    }
}
