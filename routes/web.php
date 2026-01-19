<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;


Route::get('/', [PublicController::class, "homepage"])->name("homepage");
Route::get("/brani", [PublicController::class, "brani"])->name("brani");
Route::get("/brani/create", [PublicController::class, "brani_create"])->name("brani_create");
Route::post("/brano/add", [PublicController::class, "brano_add"])->name("brano_add");
Route::get("/info/detail/{brano}", [PublicController::class, "show"])->name("brano_show");
Route::get("brani/edit/{brano}", [PublicController::class, "edit"])->name("brano_edit");
Route::put("/info/update/{brano}", [PublicController::class, "update"])->name("brano_update");
Route::delete("/info/destroy/{brano}", [PublicController::class, "destroy"])->name("brano_destroy");