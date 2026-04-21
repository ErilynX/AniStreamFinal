<?php

namespace App\Http\Controllers;

use App\Models\Episode;
use Illuminate\Http\Request;

class EpisodeController extends Controller
{
    public function show(Episode $episode)
    {
    $episode->load('anime.episodes');
    return view('episodes.show', compact('episode'));
    }

    public function store(Request $request)
    {
    $request->validate([
        'title' => 'required',
        'episode_number' => 'required',
        'video' => 'required',
        'anime_id' => 'required'
    ]);

    $episode = \App\Models\Episode::create([
        'title' => $request->title,
        'episode_number' => $request->episode_number,
        'video' => $request->video,
        'anime_id' => $request->anime_id
    ]);

    return redirect()->route('episodes.show', $episode->id);
    }
    
    public function create()
    {
    $animes = \App\Models\Anime::all();
    return view('episodes.create', compact('animes'));
    }
    public function destroy($id)
{
    $episode = \App\Models\Episode::findOrFail($id);
    $animeId = $episode->anime_id;
    $episode->delete();
    return redirect()->route('animes.show', $animeId);
}
}