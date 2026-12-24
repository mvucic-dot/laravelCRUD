<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index()
    {

        $products = [
            "iPhone 14",
            "Samsung A52s",
            "Samsung A30",
            "iPhone 13 Pro"
        ];

        return view("shop", compact('products'));
    }
}
