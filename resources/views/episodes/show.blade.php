@extends('layouts.app')

@section('content')

<style>
.watch-container {
    display: flex;
    gap: 20px;
    padding: 20px;
}

.watch-video {
    flex: 3;
}

.watch-video video {
    width: 100%;
    max-width: 900px;
    border-radius: 10px;
}

.watch-list {
    flex: 1;
    max-width: 320px;
    background: #1e1e1e;
    padding: 15px;
    border-radius: 10px;
    color: white;
    height: fit-content;
}

.episode-card {
    display: flex;
    align-items: center;
    justify-content: space-between;

    padding: 10px;
    margin-bottom: 10px;

    background: #2a2a2a;
    border-radius: 8px;

    color: white;
    text-decoration: none;

    transition: 0.2s;
}

.episode-card:hover {
    background: #3a3a3a;
    transform: scale(1.02);
}

.episode-card.active {
    background: red;
}

.episode-left {
    display: flex;
    align-items: center;
    gap: 10px;
    flex: 1;
    text-decoration: none;
    color: white;
}

.episode-left span {
    background: red;
    padding: 5px 8px;
    border-radius: 5px;
    font-weight: bold;
}

.delete-btn {
    background: none;
    border: none;
    color: #ff4b5c;
    cursor: pointer;
    font-size: 16px;
}
</style>

<div class="watch-container">

    <div class="watch-video">
        <video controls>
            <source src="{{ asset('videos/' . $episode->video) }}" type="video/mp4">
        </video>

        <h2>{{ $episode->title }}</h2>
    </div>
    <div class="watch-list">
        <h3>Episodes</h3>

        @foreach($episode->anime->episodes->sortBy('episode_number') as $ep)

            <div class="episode-card {{ $ep->id == $episode->id ? 'active' : '' }}">

                <a href="{{ route('episodes.show', $ep->id) }}" class="episode-left">
                    <span>E{{ $ep->episode_number }}</span>
                    {{ $ep->title }}
                </a>

                @auth
                @if(auth()->user()->role === 'admin')
                    <form action="{{ route('episodes.destroy', $ep->id) }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <button class="delete-btn" onclick="return confirm('Delete this episode?')">
                            🗑️
                        </button>
                    </form>
                @endif
                @endauth

            </div>

        @endforeach

    </div>

</div>

@endsection