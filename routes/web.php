<?php

use Illuminate\Support\Facades\Route;

Route::get("/", [\App\Http\Controllers\HomepageController::class, 'index']);

Route::get("/shop", [\App\Http\Controllers\ShopController::class, 'index']);

Route::get("about", function () {
    return view("about");
});

Route::get("/contact", [\App\Http\Controllers\ContactController::class, 'index']);


Route::get("/admin/all-contacts", [\App\Http\Controllers\ContactController::class, 'getAllContacts']);
Route::post("/send-contact", [\App\Http\Controllers\ContactController::class, 'sendContact']);


Route::get("/admin/add-product", [\App\Http\Controllers\ShopController::class, 'create']);
Route::post("/send-product", [\App\Http\Controllers\ShopController::class, 'sendProduct']);
Route::get("/admin/products", [\App\Http\Controllers\ShopController::class, 'getAllProducts']);

Route::get("/admin/delete-product/{product}", [\App\Http\Controllers\ShopController::class, 'delete'])->name('product.delete');

Route::get("/admin/delete-contact/{contact}", [\App\Http\Controllers\ContactController::class, 'delete'])->name('contact.delete');


