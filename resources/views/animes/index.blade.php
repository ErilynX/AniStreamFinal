@extends('layouts.app')

@section('content')

<a href="/animes/create" style="
    display:block;
    width:200px;
    margin:20px auto;
    text-align:center;
    padding:10px;
    background:#2ecc71;
    color:white;
    border-radius:5px;
    text-decoration:none;
">
    + Add Anime
</a>

<h1 style="text-align:center;">Anime Catalog</h1>

<div style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center;">

@foreach ($animes as $anime)
    <div style="
        width: 250px;
        background: #1c2b36;
        color: white;
        border-radius: 10px;
        padding: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    ">

        @if($anime->image)
            <img src="{{ asset('storage/' . $anime->image) }}" 
                 style="width:100%; height:150px; object-fit:cover; border-radius:8px;">
        @endif

        <h3>{{ $anime->title }}</h3>

        <p style="font-size: 14px;">
            {{ $anime->description }}
        </p>

        <a href="/animes/{{ $anime->id }}" style="
            display:block;
            margin-top:10px;
            text-align:center;
            padding:8px;
            border:1px solid white;
            border-radius:5px;
            text-decoration:none;
            color:white;
        ">
            View Details
        </a>

        {{-- ❤️ FAVORITOS --}}
        @auth
        <form action="{{ route('favorite.store', $anime->id) }}" method="POST" style="margin-top:10px;">
            @csrf
            <button type="submit" style="
                width:100%;
                padding:8px;
                background:#e74c3c;
                border:none;
                border-radius:5px;
                color:white;
                cursor:pointer;
            ">
                ❤️ Add to Favorites
            </button>
        </form>
        @endauth

        @guest
        <button onclick="openLoginModal()" style="
            width:100%;
            margin-top:10px;
            padding:8px;
            background:#e74c3c;
            border:none;
            border-radius:5px;
            color:white;
            cursor:pointer;
        ">
            ❤️ Add to Favorites
        </button>
        @endguest

    </div>
@endforeach

</div>

@endsection