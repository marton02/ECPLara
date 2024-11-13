<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductGroupRequest;
use App\Http\Requests\UpdateProductGroupRequest;
use App\Models\ProductGroup;
use Illuminate\Support\Facades\Storage;

class ProductGroupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $productGroups = ProductGroup::all();

        $data = [
            "ProductGroups" => $productGroups,
        ];

        return view('productGroups.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('productGroups.new');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductGroupRequest $request)
    {
        $fields = $request->all();

        $image = $request->file("image")->store("public/images/prodgroups");

        $fields["image"] = $image;

        $productGroup = ProductGroup::create($fields);

        notify()->success("Kategória sikeresen létrehozva!", "Siker!");

        return redirect(route("kategoriak.index"));
    }

    /**
     * Display the specified resource.
     */
    public function show(ProductGroup $productGroup)
    {
        $data = [
            "productGroup" => $productGroup,
        ];

        return view('productGroups.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductGroup $productGroup)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductGroupRequest $request, ProductGroup $productGroup)
    {
        $fields = $request->all();

        if(!empty($request->file("image"))) {

            Storage::delete(Storage::url($productGroup->image));

            $image = $request->file("image")->store("public/images/prodgroups");
    
            $fields["image"] = $image;
        }

        $productGroup->update($fields);

        notify()->success("Kategória sikeresen módosítva!", "Siker!");

        return redirect(route("kategoriak.index"));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProductGroup $productGroup)
    {
        //
    }
}
