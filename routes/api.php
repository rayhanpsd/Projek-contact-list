<?php

use App\Http\Controllers\ContactConttoller;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::post("/register",[AuthController::class,"register"]);
Route::post('/login',[AuthController::class,'login']);

Route::middleware("auth:sanctum")->group(function () {

Route::get("/contacts",[ContactConttoller::class,"index"]);
Route::post("/contacts",[ContactConttoller::class,"store"]);
Route::get("/contacts/{id}",[ContactConttoller::class,"show"]);
Route::put("/contacts/{id}",[ContactConttoller::class,"update"]);
Route::delete("/contacts/{contact}",[ContactConttoller::class,"destroy"]);

Route::post("/logout",[AuthController::class,"logout"]);

Route::get("/contacts/export",[ContactConttoller::class,"exportExcel"]);
Route::post("/contacts/import",[ContactConttoller::class,"importExcel"]);
Route::post("/contacts/{id}/restore",[ContactConttoller::class,"restore"]);


});

