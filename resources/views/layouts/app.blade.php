<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <meta charset="UTF-8">
    <title>Anime App</title>

    <style>

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f4f6f8;
}

.navbar {
    background: #0f2c3f;
    color: white;
    padding: 10px 20px;
    display: flex;
    align-items: center;
}

.navbar-title {
    font-weight: bold;
}

.logo {
    width: 28px;
    margin-right: 8px;
}

.navbar input {
    margin-left: 20px;
    padding: 6px;
    border-radius: 5px;
    border: none;
}

.right {
    margin-left: auto;
}

.user-box {
    display: flex;
    align-items: center;
    gap: 10px;
}

.logout-btn {
    background: #ff4b5c;
    color: white;
    border: none;
    padding: 6px 12px;
    border-radius: 6px;
    cursor: pointer;
}

.container {
    display: flex;
}

.content {
    flex: 1;
    padding: 30px;
}

.sidebar {
    width: 80px;
    background: #0f2c3f;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding-top: 20px;
    gap: 20px;
}

.sidebar-item {
    font-size: 22px;
    color: white;
    padding: 10px;
    border-radius: 10px;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
}

.sidebar-item:hover {
    background: #1f4a63;
}

.grid {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}

.card {
    width: 220px;
    background: white;
    border-radius: 12px;
    padding: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transition: 0.3s;
}

.card:hover {
    transform: scale(1.05);
}

.card img {
    width: 100%;
    border-radius: 10px;
}

.watch-btn {
    display: inline-block;
    padding: 10px 18px;
    background: linear-gradient(135deg, #ff416c, #ff4b2b);
    color: white;
    border-radius: 10px;
    text-decoration: none;
    margin-bottom: 10px;
}

.back-btn {
    display: inline-block;
    padding: 10px;
    background: #3498db;
    color: white;
    border-radius: 8px;
    text-decoration: none;
}

.delete-btn {
    background: #ff4b5c;
    color: white;
    border: none;
    padding: 6px 10px;
    border-radius: 6px;
    cursor: pointer;
}

.edit-btn {
    background: #3498db;
    color: white;
    padding: 6px 10px;
    border-radius: 6px;
    text-decoration: none;
}

.actions {
    display: flex;
    gap: 10px;
    margin-top: 10px;
}

.add-btn {
    display: inline-block;
    margin-bottom: 20px;
    padding: 10px 18px;
    background: linear-gradient(135deg, #6a11cb, #2575fc);
    color: white;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
}

.detail-container {
    display: flex;
    justify-content: center;
    margin-top: 40px;
}

.detail-card {
    display: flex;
    gap: 40px;
    background: white;
    padding: 30px;
    border-radius: 15px;
    max-width: 800px;
}

.detail-img {
    width: 300px;
    border-radius: 12px;
}

.episodes-section {
    display: flex;
    gap: 30px;
    margin: 40px auto;
    max-width: 1200px;
}

.episode-card {
    display: flex;
    gap: 10px;
    background: #2a2a2a;
    padding: 12px;
    border-radius: 10px;
    margin-bottom: 10px;
    color: white;
    text-decoration: none;
}

.episode-card span {
    background: red;
    padding: 5px 10px;
    border-radius: 6px;
}

.episode-form {
    flex: 1;
    background: #1e1e1e;
    padding: 20px;
    border-radius: 12px;
    color: white;
}

.episode-form input {
    width: 100%;
    margin-bottom: 10px;
    padding: 8px;
}

.auth-container {
    display: flex;
    justify-content: center;
    margin-top: 80px;
}

.auth-card {
    width: 350px;
    background: white;
    padding: 30px;
    border-radius: 12px;
}

.auth-card input {
    width: 100%;
    padding: 10px;
    margin-bottom: 10px;
}

.auth-card button {
    width: 100%;
    padding: 10px;
    background: #3498db;
    color: white;
    border: none;
}

.form-container {
    display: flex;
    justify-content: center;
    margin-top: 50px;
}

.form-card {
    width: 500px;
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

.form-card h2 {
    margin-bottom: 20px;
}

.form-card input,
.form-card textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 8px;
    border: 1px solid #ccc;
}

.form-card textarea {
    height: 100px;
    resize: none;
}

.form-card button {
    width: 100%;
    padding: 12px;
    background: linear-gradient(135deg, #6a11cb, #2575fc);
    color: white;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
}

.form-card button:hover {
    transform: scale(1.03);
}

.anime-layout {
    display: flex;
    gap: 50px;
    max-width: 1500px;
    margin: 50px auto;
    align-items: flex-start;
}

.left-panel {
    flex: 1;
    max-width: 300px;
    background: #1e1e1e;
    padding: 25px;
    border-radius: 15px;
    color: white;
}

.center-panel {
    flex: 2.5;
}

.right-panel {
    flex: 1.2;
    max-width: 250px;
    background: #1e1e1e;
    padding: 25px;
    border-radius: 15px;
    color: white;
}

.detail-card {
    width: 100%;
}

.left-panel, .right-panel {
    height: fit-content;
}

.detail-info {
    max-width: 500px;
}

.detail-info p {
    line-height: 1.6;
}
.modal {
    display: none;
    position: fixed;
    z-index: 999;
    inset: 0;
    background: rgba(0,0,0,0.7);
    backdrop-filter: blur(5px);
    align-items: center;
    justify-content: center;
}

.modal-box {
    background: #1e1e1e;
    color: white;
    width: 320px;
    max-width: 90%;
    padding: 25px;
    border-radius: 14px;
    text-align: center;
    box-shadow: 0 10px 40px rgba(0,0,0,0.5);
    animation: fadeIn 0.25s ease;
}

.modal-icon {
    font-size: 28px;
    margin-bottom: 10px;
}

.modal-box h2 {
    margin-bottom: 10px;
}

.modal-box p {
    font-size: 14px;
    color: #ccc;
    margin-bottom: 20px;
}

.modal-actions {
    display: flex;
    gap: 10px;
    width: 100%;
    margin-bottom: 15px;
}

.btn-primary,
.btn-secondary {
    flex: 1;
    padding: 10px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    text-align: center;
}

.btn-primary {
    background: #ff4b5c;
    color: white;
}

.btn-secondary {
    background: #333;
    color: white;
}

.btn-ghost {
    width: 100%;
    padding: 8px;
    background: transparent;
    border: none;
    color: #aaa;
    cursor: pointer;
}

.btn-primary:hover {
    background: #ff2e44;
}

.btn-secondary:hover {
    background: #444;
}

.btn-ghost:hover {
    color: white;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: scale(0.95);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}
.login-btn, .register-btn {
    padding: 8px 14px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    margin-left: 10px;
    transition: 0.2s;
}

.login-btn {
    background: #ff4b5c;
    color: white;
}

.login-btn:hover {
    background: #ff2e44;
}

.register-btn {
    background: #2c3e50;
    color: white;
}

.register-btn:hover {
    background: #34495e;
}
</style>
</head>



<body>

<div class="navbar">

    <span class="navbar-title">
        <img src="{{ asset('logo.png') }}" class="logo">
        AniStream
    </span>

    <form action="{{ route('animes.index') }}" method="GET" style="margin-left:20px;">
        <input type="text" name="search" placeholder="Search..." value="{{ request('search') }}">
    </form>

    @auth
    <div class="right user-box">
        👤 {{ auth()->user()->name }}

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="logout-btn">Logout</button>
        </form>
    </div>
    @endauth
    @guest
    <div class="right user-box">
        <a href="{{ route('login') }}" class="login-btn">Login</a>
        <a href="{{ route('register') }}" class="register-btn">Register</a>
    </div>
@endguest

</div>


<div class="container">

    <div class="sidebar">

        <a href="{{ route('animes.index') }}" class="sidebar-item" title="Home">
            🏠
        </a>

       @auth
        <a href="{{ route('favorites.index') }}" class="sidebar-item" title="Favorites">
            💖
        </a>
       @endauth

       @auth
       @if(auth()->user()->role === 'admin')
        <a href="{{ route('animes.create') }}" class="sidebar-item" title="Add Anime">
            ➕
        </a>
       @endif
       @endauth

       @auth
       @if(auth()->user()->role === 'admin')
        <a href="{{ url('/users') }}" class="sidebar-item" title="Users">
            👤
        </a>
        @endif
        @endauth

    </div>
    <div class="content">
        @yield('content')
    </div>

</div>

<div id="loginModal" class="modal">

    <div class="modal-box">

        <div class="modal-icon">🔒</div>

        <h2>You need to log in</h2>

        <p>
            To add Animes to favourites, please register or log in.
        </p>

        <div class="modal-actions">
            <a href="{{ route('login') }}" class="btn-primary">Login</a>
            <a href="{{ route('register') }}" class="btn-secondary">Register</a>
        </div>

        <button onclick="closeLoginModal()" class="btn-ghost">
            Keep watching
        </button>

    </div>

</div>


<script>
function openLoginModal() {
    document.getElementById('loginModal').style.display = 'flex';
}

function closeLoginModal() {
    document.getElementById('loginModal').style.display = 'none';
}
</script>

</body>
</html>