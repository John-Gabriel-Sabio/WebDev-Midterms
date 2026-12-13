<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\ComputeController;
use App\Http\Controllers\CreateController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SampleController;
use App\Http\Controllers\UserController;

Route::get('/', [PageController::class, 'home']);

Route::get('/create', [CreateController::class, 'create']);

Route::get('/sample', [SampleController::class, 'home'])->name('home');

Route::get('/sample/id/{id}', [SampleController::class, 'showId']);

Route::get('/sample/edit/{id}', [SampleController::class, 'edit'])->name('userEdit');

Route::get('/dashboard', [UserController::class, 'index'])->name('dashboard');

Route::get('/calculate', [ComputeController::class, 'index']);

Route::post('/calculate-submit', [ComputeController::class, 'compute'])->name('calculate.submit');

Route::post('/user', [UserController::class, 'addUser'])->name('add');;

Route::get('/user/all', [UserController::class, 'getAllUsers'])->name('user.list');

Route::get('/user/add', [UserController::class, 'index']);

Route::get('/blogs', [BlogController::class, 'index'])->name('blog.index');

Route::post('/blogs', [BlogController::class, 'store'])->name('blog.store');

Route::post('/blogs/users', [BlogController::class, 'storeUser'])
    ->name('blog.user.store');

Route::get('/usersedits/{id}', [BlogController::class, 'editUser'])->name('user.edits');

Route::put('/usersedits/{id}', [BlogController::class, 'updateUser'])->name('user.update');

Route::get('/blogsedit/{id}', [BlogController::class, 'blogEdit'])->name('blog.edit');

Route::get('/blogsshow/{id}', [blogController::class, 'blogsShow'])->name('blog.show');

Route::put('/blogsedit/{id}', [BlogController::class, 'update'])->name('blog.update');

Route::fallback([PageController::class, 'fallback']);

