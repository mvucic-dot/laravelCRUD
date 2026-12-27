<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\ShopController;

class Product extends Model
{
    protected $table = "products";
    protected $fillable = ["name", "description", "quantity", "price", "image"];
}
