<?php

use App\Http\Controllers\ApplicationStatusController;
use Illuminate\Support\Facades\Route;

Route::patch('/applications/{application}/status', [ApplicationStatusController::class, 'update'])
    ->name('applications.status.update');
Route::get('/', function () {
    return view('welcome');
});
