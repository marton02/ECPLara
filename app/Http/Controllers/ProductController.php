<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $products = Product::all();

        $data = [
            "Products" => $products,
        ];

        return view('products.index',$data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.new');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        $fields = $request->all();

        $thumbnail = $request->file("thumbnail")->store("public/images/products");

        $fields["thumbnail"] = $thumbnail;

        $product = Product::create($fields);

        notify()->success("Termék sikeresen létrehozva!","Siker!");

        return redirect(route("termekek.show",["product"=>$product]));
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {

        $data = [
            "product" => $product,
        ];

        return view('products.show',$data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        $fields = $request->all();

        $fields['visible_hun'] = $request->boolean('visible_hun');
        $fields['visible_eng'] = $request->boolean('visible_eng');
        $fields['on_sale'] = $request->boolean('on_sale');
        $fields['discontinued'] = $request->boolean('discontinued');

        if ($request->hasFile("thumbnail")) {
            Storage::delete($fields["thumbnail"]);
            $thumbnail = $request->file("thumbnail")->store("public/images/products");
            $fields["thumbnail"] = $thumbnail;
        }

        $product->update($fields);

        notify()->success("Termék sikeresen módosítva!","Siker!");

        return redirect(route("termekek.show",["product"=>$product]));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function archive(Product $product)
    {
        $product->delete();

        notify()->success("Termék sikeresen törölve!","Siker!");

        return redirect(route("termekek.index"));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        //
    }
}
