@extends('layouts.app')

@section('content')

<div class="detail-container">

    <div class="detail-card" style="flex-direction: column; align-items: center;">

        <h1>{{ $anime->title }}</h1>

        @if($anime->video)
            <video width="100%" height="400" controls>
                <source src="{{ asset('videos/' . $anime->video) }}" type="video/mp4">
                Your browser doesn't support this video.
            </video>
        @else
            <p>No video available</p>
        @endif

        <br>

        <a href="{{ route('animes.show', $anime->id) }}" class="back-btn">
            ⬅ Back
        </a>

    </div>

</div>

@endsection