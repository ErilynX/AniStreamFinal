@extends('layouts.app')

@section('content')

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


<div class="form-container">
    <div class="form-card">

        <h1>Add Anime</h1>

        <form action="{{ route('animes.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <input type="text" name="title" placeholder="Título" required>

            <textarea name="description" placeholder="Descripción" required></textarea>

            <input type="file" name="image" required>

            <button type="submit">Upload Anime</button>
        </form>

    </div>
</div>

@endsection