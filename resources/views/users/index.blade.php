@extends('layouts.app')

@section('content')

<h1>Users 👤</h1>

<div class="grid">

@foreach($users as $user)
    <div class="card">
        <h3>{{ $user->name }}</h3>

        <p>{{ $user->email }}</p>

        <div class="actions">

            @if($user->email !== 'admin@test.com')
                <form action="{{ url('/users/' . $user->id) }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <button class="delete-btn">
                        Delete
                    </button>
                </form>
            @else
                <span style="color: #888; font-size: 13px;">
                    Admin Protected
                </span>
            @endif

        </div>

    </div>
@endforeach

</div>

@endsection