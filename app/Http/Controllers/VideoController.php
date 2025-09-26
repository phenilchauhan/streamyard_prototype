<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'video' => 'required|mimes:mp4,mov,avi|max:500000'
        ]);

        $path = $request->file('video')->store('videos');

        return response()->json(['path' => $path]);
    }
}
