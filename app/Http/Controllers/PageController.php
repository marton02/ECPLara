<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePageRequest;
use App\Http\Requests\UpdatePageRequest;
use App\Models\Page;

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

        $thumbnail = $request->file("thumbnail")->store("public/images/heros");

        if (!empty($request->homeThumbnail)) {
            $homeThumbnail = $request->file("homeThumbnail")->store("public/images/thumbnails");
            $fields["homeThumbnail"] = $homeThumbnail;
        }

        $fields["thumbnail"] = $thumbnail;
        $fields["content"] = [];

        $page = Page::create($fields);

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
                return view("pages.mainThemeShow",["page"=>$page]);
                break;
            
            case 'product':
                # code...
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

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePageRequest $request, Page $page)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Page $page)
    {
        //
    }
}
