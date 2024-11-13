<?php

namespace App\Http\Controllers;

use App\Models\Carousel;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class CarouselController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate(
            [
            "photos" => [
                "required",
                "array",
            ]
            ]
        );

        foreach ($request->photos as $photo) {
            try {
                $storedPhoto = $photo->store('public/images/carousel/'.$request->page_id);
    
                $data = [
                    "file" => $storedPhoto,
                    "page_id" => $request->page_id,
                ];
    
                $carousel = Carousel::create($data);
    
                if (!$carousel->id) {
                    throw new Exception("Unknown error occured durring saving carousel.");
                }
            } catch (\Throwable $th) {
                Log::error($th->getMessage());
                notify()->error("Hiba történt a köthinta képfeltöltése közben");
                return redirect()->route("oldalak.show", ["page"=>$request->page_id]);
            }
        }
        notify()->success("Kép sikeresen feltöltve!");
        return redirect()->route("oldalak.show", ["page"=>$request->page_id]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Carousel $carousel)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Carousel $carousel)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Carousel $carousel)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Carousel $carousel)
    {
        if (empty($carousel)) {
            notify()->info("Nincs ilyen kép a körhintában");
            return ["state" => "error"];
        }

        Storage::delete(Storage::url($carousel->file));

        $carousel->delete();

        notify()->success("Kép sikeresen kitörölve");
        return ["state" => "success"];
    }
}
