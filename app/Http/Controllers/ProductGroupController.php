<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductGroupRequest;
use App\Http\Requests\UpdateProductGroupRequest;
use App\Models\ProductGroup;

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

        return view('productGroups.index',$data);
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

        notify()->success("Kategória sikeresen létrehozva!","Siker!");

        return redirect(route("kategoriak.index",["productGroup"=>$productGroup]));
    }

    /**
     * Display the specified resource.
     */
    public function show(ProductGroup $productGroup)
    {
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProductGroup $productGroup)
    {
        //
    }
}
