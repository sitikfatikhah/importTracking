<?php

use App\Http\Controllers\GlobeController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/login', function () {
    return view('auth.login');
});
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::get('/dashboard', function () {
    return view('welcome');
});
Route::get('/tracking', function () {
    return view('tracking.tracking');
});
Route::get('/geo-json', [GlobeController::class, 'index'])->name('geo');
Route::get('/ongoing-import', function () {
    return view('page.import.ongoing-import');
});
Route::get('/ongoing-project', function () {
    return view('page.import.ongoing-project');
});
Route::get('/ongoing-purchase-orders', function () {
    return view('page.po.ongoing-purchase-orders');
});
Route::get('/reports', function () {
    return view('page.report.reports');
});
