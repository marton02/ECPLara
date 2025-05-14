<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePageRequest;
use App\Http\Requests\UpdatePageRequest;
use App\Models\Accessory;
use App\Models\Page;
use App\Models\ProductGroup;
use Illuminate\Support\Facades\Storage;

class PageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pages = Page::all();

        $data = [
            "Pages" => $pages,
        ];

        return view('pages.index',$data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.new');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePageRequest $request)
    {
        $slugInLanguage = Page::where("slug",$request->slug)->where("language",$request->language)->first();

        if (!empty($slugInLanguage)) {
            notify()->error("A megadott slug és nyelv páros már létezik!","Létező oldal!");
            return redirect(route('oldalak.create'))
                        ->withInput();
        }

        $fields = $request->all();

        $fields["theme"] = "product";

        $thumbnail = $request->file("thumbnail")->store("public/images/heros");

        if (!empty($request->homeThumbnail)) {
            $homeThumbnail = $request->file("home_thumbnail")->store("public/images/thumbnails");
            $fields["home_thumbnail"] = $homeThumbnail;
        }

        $fields["thumbnail"] = $thumbnail;
        $fields["content"] = "{\n    \"lead\": \"\",\n    \"characteristic\": \"\",\n    \"pictos\": [],\n    \"categories\": [],\n    \"composition\": \"\",\n    \"domestic_guarantee\": \"\",\n    \"commercial_guarantee\": \"\",\n    \"calculator\": \"0\",\n    \"webshop\": \"https:\\/\\/walldecor3d.co.uk\\/\",\n    \"map\": null,\n    \"layer_image\": \"\",\n    \"carousel\": [],\n    \"accessories\": []\n}";



        $page = Page::create($fields);

        $home = Page::where("theme","home")->where("language",$request->language)->first();

        if (!empty($home)) {
            $homeData = json_decode($home->content,true);
            $homeData[$request->category][] = $page->id;
            $home->content = json_encode($homeData, JSON_PRETTY_PRINT);
            $home->save();
        }

        notify()->success("Oldal sikeresen létrehozva!","Siker!");

        return redirect(route("oldalak.show",["page"=>$page]));

    }

    /**
     * Display the specified resource.
     */
    public function show(Page $page)
    {
        switch ($page->theme) {
            case 'home':
                $pageData = (object)json_decode($page->content,true);
                $rawPageData = (object)json_decode($page->content,true);
                
                $otherFalPages = Page::whereNotIn("id",$pageData->fal ?? [])->where("category","fal")->where("language",$page->language)->get();
                $otherPadloPages = Page::whereNotIn("id",$pageData->padlo ?? [])->where("category","padlo")->where("language",$page->language)->get();

                foreach ($pageData->fal ?? [] as $key => $fal) {
                    $pg = Page::find($fal);
                    if (empty($pg)) {
                        unset($pageData->fal[$key]);
                        continue;
                    }
                    $pageData->fal[$key] = $pg;
                }

                foreach ($pageData->padlo ?? [] as $key => $padlo) {
                    $pg = Page::find($padlo);
                    if (empty($pg)) {
                        unset($pageData->padlo[$key]);
                        continue;
                    }
                    $pageData->padlo[$key] = $pg;
                }

                return view("pages.mainThemeShow",["page"=>$page, "pageData" => $pageData, "rawPageData" => $rawPageData, "otherFalPages"=>$otherFalPages, "otherPadloPages"=>$otherPadloPages]);
                break;
            
            case 'product':
                $ProductGroups = ProductGroup::all();
                $accessories = Accessory::all();
                $pageData = json_decode($page->content,true);
                //dd((object)$pageData);
                return view("pages.productThemeShow",["page"=>$page,"productGroups" => $ProductGroups,"pageData"=>(object)$pageData,"Accessories"=>$accessories]);
                break;
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Page $page)
    {
        //
    }

    private function slugValidator(string $slug, string $language, Page $page){

        if( !preg_match("/^[a-z-]+$/",$slug)){
            return ["status" => "error", "msg" =>"A megadott cím helytelen karaktereket tartalmaz."];
        }

        $slugInLanguage = Page::where("slug",$slug)->where("language",$language)->whereNot("id",$page->id)->first();
    
        if (!empty($slugInLanguage)) {
            return ["status" => "error", "msg" =>"A megadott slug és nyelv páros már létezik!"];
        }

        return ["status" => "ok", "msg" =>"ok"];

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePageRequest $request, Page $page)
    {

        if (!empty($request->slug)) {

            $validationResult = $this->slugValidator($request->slug, $request->language, $page);
    
            if ($validationResult["status"] != "ok") {
                notify()->error($validationResult["msg"],"Hibás slug!");
                return redirect()
                            ->back()
                            ->withInput();
            }
            
            $page->slug = $request->slug;
        }

        $page->name = $request->name;
        $page->language = $request->language;

        if (!empty($request->thumbnail)) {
            Storage::delete(Storage::url($page->thumbnail));
            $thumbnail = $request->file("thumbnail")->store("public/images/heros");
            $page->thumbnail = $thumbnail;
        }
        
        switch ($page->theme) {
            case 'home':{
                $fields = $request->all();// Specify the keys you want to extract
                $keysToExtract = ['fal', 'padlo'];
                $pageData = (object)json_decode($page->content,true);
                $partialArray = array_filter($fields, function($key) use ($keysToExtract) {
                    return in_array($key, $keysToExtract);
                }, ARRAY_FILTER_USE_KEY);
                foreach ($partialArray as $key => $value) {
                    $partialArray[$key] = json_decode($value);
                }

                $jsonObject = json_encode($partialArray, JSON_PRETTY_PRINT);
                $page->content = $jsonObject;
                break;
            }
            
            case 'product':{
                $fields = $request->all();// Specify the keys you want to extract
                $keysToExtract = ['lead', 'yturl', 'catalog', 'guide', 'guarantee', 'characteristic', 'pictos', 'technical', 'categories', 'calculator', 'webshop', 'map', 'composition', 'domestic_guarantee', 'commercial_guarantee'];
                $pageData = (object)json_decode($page->content,true);
                
                // Filter the array to include only the specified keys
                $partialArray = array_filter($fields, function($key) use ($keysToExtract) {
                    return in_array($key, $keysToExtract);
                }, ARRAY_FILTER_USE_KEY);

                if (!empty($request->layer_image)) {
                    Storage::delete(Storage::url($pageData->layer_image??""));
                    $layer_image = $request->file("layer_image")->store("public/images/layers");
                    $partialArray['layer_image'] = $layer_image;
                }else{
                    $partialArray['layer_image'] = $pageData->layer_image;
                }

                $partialArray['carousel'] = $pageData->carousel ?? [];

                $partialArray['categories'] = $partialArray['categories'] ?? [];
                
                $partialArray['accessories'] = $pageData->accessories ?? [];


                $jsonObject = json_encode($partialArray, JSON_PRETTY_PRINT);
                $page->content = $jsonObject;

                $page->category = $request->category;

                if (!empty($request->home_thumbnail)) {
                    Storage::delete(Storage::url($page->home_thumbnail));
                    $homeThumbnail = $request->file("home_thumbnail")->store("public/images/thumbnails");
                    $page->home_thumbnail = $homeThumbnail;
                }

                break;
            }
        }

        if($page->save()){

            notify()->success("Oldal sikeresen módosítva!","Siker!");
    
            return redirect(route("oldalak.show",["page"=>$page]));
        }else{

            notify()->error("Oldal módosítása sikertelen!","Hiba!");
    
            return redirect(back())->withInput();
        }


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Page $page)
    {
        if ($page->is_protected) {

            notify()->error("Védett oldal nem törölhető!","Hiba!");
    
            return redirect(route("oldalak.index"));
        }

        $page->delete();

        notify()->success("Oldal sikeresen törölve!","Siker!");

        return redirect(route("oldalak.index"));

    }
}
