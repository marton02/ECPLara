<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDownloaderRequest;
use App\Http\Requests\UpdateDownloaderRequest;
use App\Models\Downloader;
use Illuminate\Support\Facades\Storage;

class DownloaderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $downloadables = Downloader::all();

        $data = [
            "Downloadables" => $downloadables,
        ];

        return view('downloadables.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("downloadables.new");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDownloaderRequest $request)
    {
        
        $fields = $request->all();

        $file = $request->file("file")->store("public/files/download");

        $fields["file"] = $file;

        $downloadable = Downloader::create($fields);

        notify()->success("Letölthető tartalom sikeresen létrehozva!", "Siker!");

        return redirect(route("letolthetotartalmak.show", ["downloader"=>$downloadable]));
    }

    /**
     * Display the specified resource.
     */
    public function show(Downloader $downloader)
    {

        $data = [
            "downloadable" => $downloader,
        ];

        return view('downloadables.show', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDownloaderRequest $request, Downloader $downloader)
    {
        $fields = $request->all();

        if ($request->hasFile("file")) {
            Storage::delete($fields["file"]);
            $file = $request->file("file")->store("public/files/download");
            $fields["file"] = $file;
        }

        $downloader->update($fields);

        notify()->success("Letölthető állomány sikeresen módosítva!", "Siker!");

        return redirect(route("letolthetotartalmak.show", ["downloader"=>$downloader]));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Downloader $downloader)
    {
        //
    }

    public function download($slug)
    {
        
        $downloadable = Downloader::where("slug", $slug)->first();

        if(empty($downloadable)) {
            abort(404, 'Requested file not found');
        }

        $fileName = $downloadable->name.".".explode(".", $downloadable->file)[1];

        return Storage::download($downloadable->file, $fileName);
    }
}
