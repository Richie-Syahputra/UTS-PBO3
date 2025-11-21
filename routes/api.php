<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// REVISI: Hapus "Api\" karena Controller berada di namespace dasar App\Http\Controllers
Route::resource('agenda', \App\Http\Controllers\AgendaController::class);