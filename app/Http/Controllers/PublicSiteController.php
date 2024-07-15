<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class PublicSiteController extends Controller
{

    public function mainSite(){

        return view('welcome');
    }
}
