<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anime;
use App\Models\User;


class AnimeController extends Controller
{
    public function index(Request $request)
    {
    $search = $request->search;

    $animes = Anime::query();

    if ($search) {
        $animes->where(function ($query) use ($search) {
            $query->where('title', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
        });
    }

    $animes = $animes->get();

    return view('catalog', compact('animes'));
    }
    public function login(Request $request)
    {
        if ($request->email && $request->password) {
        return redirect()->route('animes.index');
        }
    return back();
    }
    public function create()
    {
    return view('animes.create');
    }
    public function store(Request $request)
    {
    $request->validate([
    'title' => 'required',
    'description' => 'required',
    'image' => 'required|image|mimes:jpg,jpeg,png'
     ]);

    $imageName = time() . '.' . $request->image->extension();
    $request->image->move(public_path('images'), $imageName);

    Anime::create([
        'title' => $request->title,
        'description' => $request->description,
        'image' => $imageName
    ]);

    return redirect()->route('animes.index');
    }

    public function show(Anime $anime)
    {
    $anime->load('episodes');

    return view('animes.show', compact('anime'));
    }
    public function destroy(Anime $anime)
    {
    $anime->delete();
    return redirect('/animes');
    }
    public function watch($id)
    {
    $anime = Anime::findOrFail($id);
    return view('animes.watch', compact('anime'));
    }  
    public function register(Request $request)
    {
    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password)
    ]);

    return redirect('/login');
    }  
    public function edit($id)
    {
    $anime = Anime::findOrFail($id);
    return view('animes.edit', compact('anime'));
    }
    public function update(Request $request, $id)
{
    $anime = Anime::findOrFail($id);

    $request->validate([
        'title' => 'required',
        'description' => 'required',
        'image' => 'nullable|image|mimes:jpg,jpeg,png'
    ]);

    $anime->title = $request->title;
    $anime->description = $request->description;

    if ($request->hasFile('image')) {

        if ($anime->image && file_exists(public_path('images/' . $anime->image))) {
            unlink(public_path('images/' . $anime->image));
        }

        $imageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('images'), $imageName);

        $anime->image = $imageName;
    }

    $anime->save();

    return redirect()->route('animes.index');
    }
    }
