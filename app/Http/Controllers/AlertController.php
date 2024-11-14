<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlertController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $alerts = Alert::all();

        $data = [
            "alerts" => $alerts,
        ];

        return view('alerts.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('alerts.new');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $fields = $request->all();

        if (!empty($request->image)) {
            $fields["background"] = $request->file("image")->store("public/images/alerts");
        }

        Alert::create($fields);

        notify()->success("Értesítés sikeresen létrehozva!", "Siker!");

        return redirect(route("ertesitesek.index"));

    }

    /**
     * Display the specified resource.
     */
    public function show(Alert $alert)
    {

        $data = [
            "alert" => $alert,
        ];

        return view('alerts.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Alert $alert)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Alert $alert)
    {
        $fields = $request->all();

        if(!empty($request->file("image"))) {

            if (!empty($alert->background)) {
                Storage::delete(Storage::url($alert->background));
            }

            $image = $request->file("image")->store("public/images/alerts");
    
            $fields["background"] = $image;
        }

        $alert->update($fields);

        notify()->success("Értesítés sikeresen módosítva!", "Siker!");

        return redirect(route("ertesitesek.index"));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Alert $alert)
    {
        if (!empty($alert->background)) {
            Storage::delete(Storage::url($alert->background));
        }

        $alert->delete();

        notify()->success("Értesítés sikeresen törölve!", "Siker!");

        return redirect(route("ertesitesek.index"));
    }
}
