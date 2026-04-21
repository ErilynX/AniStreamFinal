@extends('layouts.auth')

@section('content')

<div class="auth-container">

    <div class="auth-card">

        <h2>Welcome Back!</h2>

        @if ($message = Session::get('danger'))
            <div class="error-box">
                {{ $message }}
            </div>
        @endif

        @if ($errors->any())
            <div class="error-box">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf

            <input 
                type="email" 
                name="email" 
                placeholder="Email" 
                value="{{ old('email') }}" 
                required
            >

            <input 
                type="password" 
                name="password" 
                placeholder="Password" 
                required
            >

            <button type="submit">Login</button>
        </form>

        <p>
            No account?
            <a href="{{ url('/register') }}">Register</a>
        </p>

    </div>

</div>

@endsection