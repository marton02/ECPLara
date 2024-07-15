<?php

use Illuminate\Support\Facades\Route;

use App\Http\Middleware\language;
use App\Http\Middleware\siteConfig;
use Illuminate\Support\Facades\Auth;

Route::middleware([language::class, siteConfig::class])->group(function () {
    Route::get('/', [App\Http\Controllers\PublicSiteController::class, 'mainSite']);
});

Route::group([
    'prefix' => "admin",
],function(){

    Auth::routes(['register' => false]);
    
    Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    
    Route::middleware('auth')->group(function () {

        Route::resource('beallitasok',\App\Http\Controllers\SiteSettingController::class);

        Route::resource('oldalak',\App\Http\Controllers\PageController::class)->parameters([
            "oldalak"=>"page",
        ]);

        Route::view('about', 'about')->name('about');
    
        Route::get('users', [\App\Http\Controllers\UserController::class, 'index'])->name('users.index');
    
        Route::get('profile', [\App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
        Route::put('profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    });
    
});