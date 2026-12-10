<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\StudentController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public pages (Figure 1.1, 2.1)
|--------------------------------------------------------------------------
*/
Route::get('/', [ItemController::class, 'home'])->name('home');
Route::get('/items', [ItemController::class, 'index'])->name('items.index');

/*
|--------------------------------------------------------------------------
| Guest only: register + login (Figure 1.2, 1.3, 3.1)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.attempt');
});

/*
|--------------------------------------------------------------------------
| Logged-in student pages (Figure 1.4, 1.5, 2.2, 2.3)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    Route::get('/my-reports', [StudentController::class, 'myReports'])->name('my-reports');

    // "create" must be declared before "{item}"
    Route::get('/items/create', [ItemController::class, 'create'])->name('items.create');
    Route::post('/items', [ItemController::class, 'store'])->name('items.store');
    Route::get('/items/{item}', [ItemController::class, 'show'])->whereNumber('item')->name('items.show');
});

/*
|--------------------------------------------------------------------------
| Administrator pages (Figure 3.2, 3.3, 3.4)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', AdminOnly::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/items', [AdminController::class, 'items'])->name('items');
    Route::get('/items/{item}', [AdminController::class, 'show'])->name('items.show');
    Route::get('/items/{item}/edit', [AdminController::class, 'edit'])->name('items.edit');
    Route::put('/items/{item}', [AdminController::class, 'update'])->name('items.update');
    Route::delete('/items/{item}', [AdminController::class, 'destroy'])->name('items.destroy');
    Route::patch('/items/{item}/status', [AdminController::class, 'toggleStatus'])->name('items.status');
});
