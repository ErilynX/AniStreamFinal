@extends('layouts.app')

@section('content')

<div style="max-width:1200px; margin:0 auto;">

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">
        <h1 style="margin:0;">Anime Catalog</h1>

        @auth
            @php $isAdmin = auth()->user()->role === 'admin'; @endphp
        @endauth
    </div>

    <div class="grid">

        @if($animes->isEmpty())

            <div style="
                width:100%;
                padding:25px;
                background:white;
                border-radius:12px;
                text-align:center;
                box-shadow:0 8px 20px rgba(0,0,0,0.1);
            ">
                No animes found

                @if(request('search'))
                    <br>
                    <small>for "{{ request('search') }}"</small>
                @endif
            </div>

        @else

            @foreach($animes as $anime)

                <div class="card" style="display:flex; flex-direction:column; justify-content:space-between;">

                    <a href="{{ route('animes.show', $anime->id) }}" 
                       style="text-decoration:none; color:inherit;">

                        <img src="{{ asset('images/' . $anime->image) }}" 
                             alt="{{ $anime->title }}" 
                             style="height:300px; object-fit:cover;">

                        <h3 style="margin:10px 0 5px;">
                            {{ $anime->title }}
                        </h3>

                        <p style="font-size:14px; color:#666;">
                            {{ Str::limit($anime->description, 80) }}
                        </p>
                    </a>
                    <div style="margin-top:10px;">

                        @auth
                            @php
                                $isFavorite = auth()->user()->favorites->contains($anime->id);
                            @endphp

                            <form action="{{ route('favorite.toggle', $anime->id) }}" method="POST">
                                @csrf
                                <button type="submit" style="
                                    width:100%;
                                    padding:10px;
                                    border:none;
                                    border-radius:8px;
                                    cursor:pointer;
                                    font-weight:bold;
                                    transition:0.2s;
                                    background: {{ $isFavorite ? '#2ecc71' : '#e74c3c' }};
                                    color:white;
                                "
                                onmouseover="this.style.opacity='0.9'"
                                onmouseout="this.style.opacity='1'">
                                    {{ $isFavorite ? '💖 In Favorites' : '❤️ Add to Favorites' }}
                                </button>
                            </form>
                        @endauth

                        @guest
                            <button onclick="openLoginModal()" style="
                                width:100%;
                                padding:10px;
                                background:#e74c3c;
                                border:none;
                                border-radius:8px;
                                color:white;
                                cursor:pointer;
                                font-weight:bold;
                                transition:0.2s;
                            "
                            onmouseover="this.style.opacity='0.9'"
                            onmouseout="this.style.opacity='1'">
                                ❤️ Add to Favorites
                            </button>
                        @endguest

                    </div>
                    @auth
                        @if($isAdmin)
                            <div class="actions" style="margin-top:10px;">

                                <form action="{{ route('animes.destroy', $anime->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="delete-btn">Delete</button>
                                </form>

                                <a href="{{ route('animes.edit', $anime->id) }}" class="edit-btn">
                                    Edit
                                </a>

                            </div>
                        @endif
                    @endauth

                </div>

            @endforeach

        @endif

    </div>

</div>

@endsection