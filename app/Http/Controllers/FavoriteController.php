<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function toggle($animeId)
    {
        $user = Auth::user();

        $exists = Favorite::where('user_id', $user->id)
                          ->where('anime_id', $animeId)
                          ->first();

        if ($exists) {
            $exists->delete(); // quitar
        } else {
            Favorite::create([
                'user_id' => $user->id,
                'anime_id' => $animeId
            ]);
        }

        return back();
    }

    public function index()
    {
    $user = Auth::user();

    $favorites = $user->favorites()->get();

    return view('favorites.index', compact('favorites'));
    }
}