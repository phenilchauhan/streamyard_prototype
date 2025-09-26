<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stream;

class StreamController extends Controller
{
    public function index() {
        $streams = Stream::all();
        return view('streams.index', compact('streams'));
    }

    public function show($id) {
        $stream = Stream::findOrFail($id);
        return view('streams.show', compact('stream'));
    }

    public function create(Request $request) {
        $stream = Stream::create([
            'host_id' => $request->host_id,
            'title' => $request->title,
            'type' => 'live'
        ]);
        return redirect("/stream/{$stream->id}");
    }

    public function schedule(Request $request) {
        $stream = Stream::create([
            'host_id' => $request->host_id,
            'title' => $request->title,
            'type' => 'pre-recorded',
            'video_path' => $request->video_path,
            'scheduled_at' => $request->scheduled_at,
            'status' => 'pending'
        ]);
        return redirect("/stream/{$stream->id}");
    }
}
