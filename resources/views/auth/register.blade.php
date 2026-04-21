@extends('layouts.auth')

@section('content')

<div class="auth-card">

    <h2>Create Account</h2>

    <form action="{{ url('/register') }}" method="POST">
        @csrf

        <input type="text" name="name" placeholder="Name" required>

        <input type="email" name="email" placeholder="Email" required>

        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Register</button>
    </form>

    <p>
        Already an account?
        <a href="{{ url('/login') }}">Login</a>
    </p>

</div>

@endsection