<?php

use App\Http\Controllers\FrontController;
use App\Http\Controllers\Admin\TermController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\AdController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SceneTermController;
use Illuminate\Support\Facades\Route;

// フロント
Route::get('/', [FrontController::class, 'index'])->name('home');

Route::get('/category/{category:slug}', [FrontController::class, 'category'])
    ->name('category.show');

Route::get('/scenes/{scene:slug}', [FrontController::class, 'scene'])
    ->name('scene.show');

Route::get('/{term:slug}', [FrontController::class, 'show'])
    ->name('term.show');


// 管理画面ログイン
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login'])->name('login.post');
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');
});

// 管理画面 (要認証)
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::resource('terms', TermController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('ads', AdController::class);
    Route::resource('scene_terms', SceneTermController::class);
    // サイト設定
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [SettingController::class, 'update'])->name('settings.update');
});
