<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/over', function () {
    return view('about');
});

Route::get('/afspraak', function () {
    return view('contact');
});


Route::get('/over/gevel', function () {
    return view('over/gevel');
});

Route::get('/over/naisolatie', function () {
    return view('over/na');
});

Route::get('/over/parels', function () {
    return view('over/pearls');
});

Route::get('/over/pur', function () {
    return view('over/pur');
});

Route::get('/over/uf', function () {
    return view('over/uf');
});

Route::get('/over/wol', function () {
    return view('over/wool');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
