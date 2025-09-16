<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FormController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $products = Product::latest()->paginate(10);
    return view('welcome', compact('products'));
});

Route::middleware(['auth'])->group(function () {
    // Resource forms → tapi nama route pakai singular (form.*)
    Route::resource('forms', FormController::class)->names([
    'index'   => 'form.index',
    'create'  => 'form.create',
    'store'   => 'form.store',
    'show'    => 'form.show',
    'edit'    => 'form.edit',
    'update'  => 'form.update',
    'destroy' => 'form.destroy',
]);


    // Custom approve & decline
    Route::post('/forms/{id}/approve', [FormController::class, 'approve'])->name('form.approve');
    Route::post('/forms/{id}/decline', [FormController::class, 'decline'])->name('form.decline');
});

// Dashboard diarahkan ke DashboardController@index
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('products', ProductController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
