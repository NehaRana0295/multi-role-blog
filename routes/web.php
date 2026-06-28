<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| All browser-based routes are defined here.
| This project has two authentication systems:
|
| 1. Default User Authentication (web guard)
| 2. Admin Authentication (admin guard)
|
| In Module 1, only Admin authentication routes are added.
|
*/

/*
|--------------------------------------------------------------------------
| Guest Admin Routes
|--------------------------------------------------------------------------
|
| These routes are only accessible if the admin is NOT logged in.
|
*/

Route::middleware('guest:admin')->group(function () {

    // Display the Admin Login Form
    Route::get('/admin/login', [AuthController::class, 'showLogin'])
        ->name('admin.login');

    // Handle the Login Form Submission
    Route::post('/admin/login', [AuthController::class, 'login'])
        ->name('admin.login.submit');
});


/*
|--------------------------------------------------------------------------
| Authenticated Admin Routes
|--------------------------------------------------------------------------
|
| These routes require an authenticated admin.
| If someone tries to access them without logging in,
| Laravel automatically redirects to the login page.
|
*/

Route::middleware('auth:admin')->group(function () {

    // Admin Dashboard
    Route::get('/admin/dashboard', [AuthController::class, 'dashboard'])
        ->name('admin.dashboard');

    // Logout
    Route::post('/admin/logout', [AuthController::class, 'logout'])
        ->name('admin.logout');
});


/*
|--------------------------------------------------------------------------
| Default Welcome Route
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});