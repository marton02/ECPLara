<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\ProductGroup;
use App\Models\SiteSetting;
use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;

class PublicSiteController extends Controller
{

    public function mainSite()
    {

        $locale = $this->getLocale();

        $data = Page::where("slug", "home")->where("language", $locale)->first();

        $content = json_decode($data->content);

        foreach ($content as $type => $pageIds) {
            $pages = [];
            foreach ($pageIds as $id) {
                $page = Page::find($id);
                if (empty($page)) {
                    continue;
                }
                $pages[] = $page;
            }
            $content->$type = $pages;
        }


        return view('welcome', ["page"=>$data,"content"=>(object)$content]);
    }

    private function getLocale()
    {
        return App::currentLocale() == "hu" ? "hun" : "eng";
    }

    public function changeLanguage(Request $request)
    {
        Cookie::make("language", substr($request->getRequestUri(), 1), 525948, "/");
        return redirect()->back()->cookie("language", substr($request->getRequestUri(), 1), 525948);
    }

    public function showProduct($slug)
    {
        $page = Page::where("slug", $slug)->where("language", $this->getLocale())->first();

        if (empty($page)) {
            abort(404);
        }

        $content = json_decode($page->content);

        $productCategories = ProductGroup::whereIn("id", $content->categories)->get();

        foreach ($productCategories as $key => $category) {
            $productCategories[$key]->name = $this->getLocale() == "hun" ? $category->name_hun : $category->name_eng;
            $productCategories[$key]->subtitle = $this->getLocale() == "hun" ? $category->subtitle_hun : $category->subtitle_eng;
            $productCategories[$key]->desc = $this->getLocale() == "hun" ? $category->desc_hun : $category->desc_eng;
            foreach($category->products as $product) {
                $product->name = $this->getLocale() == "hun" ? $product->name_hun : $product->name_eng;
                if ($this->getLocale() == "hun") {
                    $product->visible = $product->visible_hun;
                    $product->sqm_price = $product->sqm_price_hun;
                    $product->unit_price = $product->unit_price_hun;
                } else {
                    $product->visible = $product->visible_eng;
                    $product->sqm_price = $product->sqm_price_eng;
                    $product->unit_price = $product->unit_price_eng;
                }
            }
            $productCategories[$key]->products = $category->products->where("visible", true);
        }

        $accessories = [];

        foreach ($page->accessories as $key => $accessory) {
            $tmp = [];
            $tmp["name"] = $this->getLocale() == "hun" ? $accessory->name_hun : $accessory->name_eng;
            $tmp["desc"] = $this->getLocale() == "hun" ? $accessory->desc_hun : $accessory->desc_eng;
            $tmp["image"] = $accessory->image;
            $accessories[$key] = (object)$tmp;
        }

        $content->categories = $productCategories;
        $content->accessories = $accessories;

        return view('product', ["page"=>$page,"content"=>(object)$content]);
    }
}
