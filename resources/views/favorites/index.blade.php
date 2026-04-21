@extends('layouts.app')

@section('content')

<div style="max-width:1200px; margin:0 auto;">

    <h1 style="margin-bottom:20px;">💖 My Favorites</h1>

    <div class="grid">

        @if($favorites->isEmpty())

            <div style="
                width:100%;
                padding:30px;
                background:white;
                border-radius:10px;
                text-align:center;
                box-shadow:0 5px 15px rgba(0,0,0,0.1);
            ">
                You have no favorites yet!
            </div>

        @else

            @foreach($favorites as $anime)

                <div class="card">

                    <a href="{{ route('animes.show', $anime->id) }}" style="text-decoration:none; color:inherit;">
                        <img src="{{ asset('images/' . $anime->image) }}" style="height:180px; object-fit:cover;">
                        <h3 style="margin-top:10px;">{{ $anime->title }}</h3>
                    </a>

                    <form action="{{ route('favorite.toggle', $anime->id) }}" method="POST">
                        @csrf
                        <button type="submit" style="
                            width:100%;
                            padding:10px;
                            background:#2ecc71;
                            border:none;
                            border-radius:8px;
                            color:white;
                            font-weight:bold;
                            cursor:pointer;
                        ">
                            💖 Remove from Favorites
                        </button>
                    </form>

                </div>

            @endforeach

        @endif

    </div>

</div>

@endsection