<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;


Route::get('/', [PublicController::class, "homepage"])->name("homepage");
Route::get("/brani", [PublicController::class, "brani"])->name("brani");
Route::get("/brani/create", [PublicController::class, "brani_create"])->name("brani_create");
Route::post("/brano/add", [PublicController::class, "brano_add"])->name("brano_add");