<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class uploadController extends Controller
{
    function upload (Request $request) {
        echo "Worked";
        $path = $request->file('file')->store('public');
        $fileNameArray = explode("/", $path);
        $fileName=$fileNameArray[1];
        return view('display', ['path'=>$fileName]);

        
    }
}
