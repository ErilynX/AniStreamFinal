@extends('layouts.app')

@section('content')

<style>
    .edit-image {
    width: 100%;
    max-width: 400px;
    border-radius: 10px;
    margin-top: 10px;
}
</style>

<div class="form-container">

    <div class="form-card">

        <h1>Edit Anime</h1>

        <form action="{{ route('animes.update', $anime->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <input type="text" name="title" value="{{ $anime->title }}" required>

            <textarea name="description" rows="4" required>{{ $anime->description }}</textarea>

            <div class="current-image">
                <p>Current Image:</p>
                <img src="{{ asset('images/' . $anime->image) }}" class="edit-image">
            </div>

            <input type="file" name="image">

            <button type="submit">Update</button>

        </form>

    </div>

</div>

@endsection