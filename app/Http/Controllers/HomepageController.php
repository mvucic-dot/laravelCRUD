<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class HomepageController extends Controller
{
    public function index()
    {
        $currentHour = date("H");

        $currentTime = date("h:i:s");

        $products = Product::latest()->take(6)->get();

        return view('welcome', compact('currentTime', 'currentHour', 'products'));

    }

    


}
