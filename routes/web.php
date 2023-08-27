<?php

use App\Models\ProjectCategory;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MapController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;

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
    return view('welcome');
})->name('main');

Route::get('/panel', function () {
    return view('panel', ['categories' => ProjectCategory::all()]);
})->middleware(['auth', 'verified'])->name('panel');

Route::get('/map', [MapController::class, 'index'])->name('map');


Route::get('/login', function() {
    return view('auth/login');
})->name('login');

Route::get('/register', function() {
    return view('auth/register');
})->name('register');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/panel', [ProjectController::class, 'store'])->name('projects.store');
});


require __DIR__.'/auth.php';


