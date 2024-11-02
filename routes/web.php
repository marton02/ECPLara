<?php

use Illuminate\Support\Facades\Route;

use App\Http\Middleware\language;
use App\Http\Middleware\siteConfig;
use Illuminate\Support\Facades\Auth;

Route::get('/en',[App\Http\Controllers\PublicSiteController::class, 'changeLanguage']);
Route::get('/hu',[App\Http\Controllers\PublicSiteController::class, 'changeLanguage']);

Route::get('/files/{slug}',[\App\Http\Controllers\DownloaderController::class,"download"]);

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

        Route::resource('termekek',\App\Http\Controllers\ProductController::class)->parameters([
            "termekek"=>"product",
        ]);
        Route::delete('termekek/{product}/archive',[\App\Http\Controllers\ProductController::class,"archive"])->name("termekek.archive");

        Route::resource('kategoriak',\App\Http\Controllers\ProductGroupController::class)->parameters([
            "kategoriak"=>"productGroup",
        ]);

        Route::resource('letolthetotartalmak',\App\Http\Controllers\DownloaderController::class)->parameters([
            "letolthetotartalmak"=>"downloader",
        ]);

        Route::resource("carousel",\App\Http\Controllers\CarouselController::class);

        Route::view('about', 'about')->name('about');
    
        Route::get('users', [\App\Http\Controllers\UserController::class, 'index'])->name('users.index');
    
        Route::get('profile', [\App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
        Route::put('profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    });
    
});


Route::middleware([language::class, siteConfig::class])->group(function () {
    Route::get('/', [App\Http\Controllers\PublicSiteController::class, 'mainSite']);
    Route::get('/{slug}',[App\Http\Controllers\PublicSiteController::class, 'showProduct']);
});