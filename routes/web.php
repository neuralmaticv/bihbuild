<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MapController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PanelController;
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

Route::get('/panel', [PanelController::class, 'index'])->middleware(['auth', 'verified'])->name('panel');

Route::get('/projects/create', [ProjectController::class, 'create'])->middleware(['auth', 'verified'])->name('project.create');

Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->middleware(['auth', 'verified'])->name('project.edit');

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
    Route::post('/projects/create', [ProjectController::class, 'store'])->name('project.store');
    Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('project.update');
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('project.destroy');
    Route::post('/users/{user}/add-admin-role', [UserController::class, 'addAdminRole'])->name('users.addAdminRole');
    Route::post('/users/{user}/remove-admin-role', [UserController::class, 'removeAdminRole'])->name('users.removeAdminRole');
});

Route::get('/panel/get-projects', [ProjectController::class, 'getProjectsByCategory'])->name('get-projects');

Route::get('/find-nearest-place', [ProjectController::class, 'findNearestPlace']);

require __DIR__.'/auth.php';
