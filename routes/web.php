<?php
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class,"homepage"])->name("homepage");

Route::get('/servizi', [PublicController::class,"servizi"])->name("servizi");

Route::get('/chisiamo', [PublicController::class,"chiSiamo"])->name("chisiamo");

Route::get("/aboutme/{id}",[PublicController::class,"aboutMe"])->name("chisono");