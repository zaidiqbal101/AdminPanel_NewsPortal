<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
    
// Route::get('/', [AdminController::class, 'dashboard'])->name('home');
Route::redirect('/', '/admin/dashboard');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/articles', [AdminController::class, 'articles'])->name('articles');
    Route::get('/articles/fetch/{category}', [AdminController::class, 'fetchArticles']);
    Route::post('/articles/store/{category}', [AdminController::class, 'storeArticle']);
    Route::post('/articles/update/{category}/{id}', [AdminController::class, 'updateArticle']);
    Route::delete('/articles/delete/{category}/{id}', [AdminController::class, 'deleteArticle']);
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
});

Route::post('admin/articles/toggle-publish/{category}/{id}', [AdminController::class, 'togglePublish']);


