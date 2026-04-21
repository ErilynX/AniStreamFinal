@extends('layouts.app')

@section('content')

<div class="anime-layout">

    @auth
        @if(auth()->user()->role === 'admin')
        <div class="left-panel">
            <h3>Add Episode</h3>

            <form method="POST" action="/episodes" enctype="multipart/form-data">
                @csrf

                <input type="hidden" name="anime_id" value="{{ $anime->id }}">

                <input type="text" name="title" placeholder="Title" required>
                <input type="number" name="episode_number" placeholder="Episode" required>
                <input type="text" name="video" placeholder="EpisodeExactName" required>

                <button type="submit">Upload Episode</button>
            </form>
        </div>
        @endif
    @endauth


    <div class="center-panel">

        <div class="detail-card">
            <img src="{{ asset('images/' . $anime->image) }}" class="detail-img">

            <div class="detail-info">
                <h1>{{ $anime->title }}</h1>

                <p>{{ $anime->description }}</p>

                @if($anime->episodes->count() > 0)
                    <a href="{{ route('episodes.show', $anime->episodes->sortBy('episode_number')->first()->id) }}" class="watch-btn">
                        ▶ Play
                    </a>
                @else
                    <p style="color: gray;">Theres no episodes yet. . .</p>
                @endif

                <a href="{{ route('animes.index') }}" class="back-btn">
                    ⬅ Back
                </a>
            </div>
        </div>

    </div>


    <div class="right-panel">

        <h3>Episodes List</h3>

        @forelse($anime->episodes->sortBy('episode_number') as $episode)
            <a href="{{ route('episodes.show', $episode->id) }}" class="episode-card">
                <span>E{{ $episode->episode_number }}</span>
                <p>{{ $episode->title }}</p>
            </a>
        @empty
            <p style="color: gray;">Theres no episodes yet . . .</p>
        @endforelse

    </div>

</div>

@endsection