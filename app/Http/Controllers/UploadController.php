<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UploadController extends Controller
{
    public function ckUpload(Request $request)
    {
        if ($request->hasFile('upload')) {
            $originName = $request->file('upload')->getClientOriginalName();
            $fileName = pathinfo($originName, PATHINFO_FILENAME);
            $extension = $request->file('upload')->getClientOriginalExtension();
            $fileName = $fileName . '_' . time() . '.' . $extension;

            $uploaded = $request->file('upload')->store("public/media");

            $url = Storage::url($uploaded);
            return response()->json(['fileName' => $fileName, 'uploaded'=> 1, 'url' => $url]);
        } else{
            return response()->json(['uploaded'=> 0, 'error' => ['message' => 'Hiba történt a fájl feltöltése közben']]);
        }
    }
}
