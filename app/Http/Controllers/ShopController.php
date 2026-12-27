<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ShopController extends Controller
{
    public function index()
    {

        $products = Product::all();
        
        return view("shop", compact('products'));
    }

    public function getAllProducts()
    {
    $products = Product::all();

    return view("/admin/products", compact('products'));
    }

    public function create()
    {
        return view("admin/add-product");
    }

    public function sendProduct(Request $request)
    {
        $request->validate([
            "name" => "required|string|min:2",
            "description" => "required|string|min:5",
            "price" => "required|numeric",
            "quantity" => "required|integer",
            "image" => "required|string"
        ]);

        Product::create([
            "name" => $request->get("name"),
            "description" => $request->get("description"),
            "price" => $request->get("price"),
            "quantity" => $request->get("quantity"),
            "image" => $request->get("image")
        ]);

        return redirect("/admin/products");
    }

    public function delete($product)
    {
        
        $singleProduct = Product::where(['id' => $product])->first();

        if ($singleProduct === null) {
            abort(404);
        }
        
        $singleProduct->delete();

        return redirect()->back();
    }
}
