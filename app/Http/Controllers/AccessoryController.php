<?php

namespace App\Http\Controllers;

use App\Models\Accessory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AccessoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $accessories = Accessory::all();

        $data = [
            "Accessories" => $accessories,
        ];

        return view('accessories.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        return view('accessories.new');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $fields = $request->all();

        $image = $request->file("image")->store("public/images/accessories");

        $fields["image"] = $image;

        $productGroup = Accessory::create($fields);

        notify()->success("Kiegészítő sikeresen létrehozva!", "Siker!");

        return redirect(route("kiegeszitok.index"));
    }

    /**
     * Display the specified resource.
     */
    public function show(Accessory $accessory)
    {

        $data = [
            "accessory" => $accessory,
        ];

        return view('accessories.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Accessory $accessory)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Accessory $accessory)
    {
        $fields = $request->all();

        if(!empty($request->file("image"))) {

            Storage::delete(Storage::url($accessory->image));

            $image = $request->file("image")->store("public/images/accessories");
    
            $fields["image"] = $image;
        }

        $accessory->update($fields);

        notify()->success("Kiegészítő sikeresen módosítva!", "Siker!");

        return redirect(route("kiegeszitok.index"));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Accessory $accessory)
    {
        Storage::delete(Storage::url($accessory->image));

        $accessory->delete();

        notify()->success("Kiegészítő sikeresen törölve!", "Siker!");

        return redirect(route("kiegeszitok.index"));
    }
}
