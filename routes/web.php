<?php

use Illuminate\Support\Facades\Route;

use App\Http\Middleware\language;
use App\Http\Middleware\siteConfig;
use App\Models\Accessory;
use App\Models\Page;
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

        Route::resource("kiegeszitok",\App\Http\Controllers\AccessoryController::class)->parameters([
            "kiegeszitok"=>"accessory",
        ]);
        Route::get("kiegeszitok/{accessory}/addto/{page}",function (Accessory $accessory, Page $page){
            $page->accessories()->attach($accessory,["created_at"=>date("Y-m-d H:i:s"),"updated_at"=>date("Y-m-d H:i:s")]);
            return ["state"=>"success"];
        })->name("kiegeszitok.addto");
        Route::get("kiegeszitok/{accessory}/removefrom/{page}",function (Accessory $accessory, Page $page){
            $page->accessories()->detach($accessory);
            return ["state"=>"success"];
        })->name("kiegeszitok.removefrom");

        Route::resource('ertesitesek',\App\Http\Controllers\AlertController::class)->parameters([
            "ertesitesek"=>"alert",
        ]);
    
        Route::get('users', [\App\Http\Controllers\UserController::class, 'index'])->name('users.index');
        Route::get('users/create', [\App\Http\Controllers\UserController::class, 'create'])->name('users.create');
        Route::post('users/create', [\App\Http\Controllers\UserController::class, 'store'])->name('users.store');
        Route::get('users/{user}', [\App\Http\Controllers\UserController::class, 'view'])->name('users.show');
        Route::put('users/{user}', [\App\Http\Controllers\UserController::class, 'update'])->name('users.update');
        Route::delete('users/{user}', [\App\Http\Controllers\UserController::class, 'destroy'])->name('users.destroy');
    
        Route::get('profile', [\App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
        Route::put('profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');

        Route::post("ckupload",[\App\Http\Controllers\UploadController::class,"ckUpload"])->name("ckeditor.upload");
    });
    
});


Route::middleware([language::class, siteConfig::class])->group(function () {
    Route::get('/', [App\Http\Controllers\PublicSiteController::class, 'mainSite']);
    Route::post("sendEmail",[\App\Http\Controllers\PublicEmailController::class,'sendEmail'])->name("public.sendemail");
    Route::get('/{slug}',[App\Http\Controllers\PublicSiteController::class, 'showProduct']);
});