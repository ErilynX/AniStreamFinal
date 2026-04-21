<!DOCTYPE html>
<html>
<head>
    <title>AniStream</title>

    <style>
        body {
            margin: 0;
            background: #6f8fa3;
            font-family: Arial;
        }

        .sidebar {
            width: 90px;
            height: 100vh;
            background: #0f2c3f;
            position: fixed;
            color: white;
        }

        .sidebar a {
            display: block;
            padding: 20px;
            text-align: center;
            color: white;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #18445e;
        }

        .main {
            margin-left: 90px;
        }

        .topbar {
            background: #0f2c3f;
            padding: 15px;
            color: white;
            display: flex;
            justify-content: space-between;
        }

        .content {
            padding: 20px;
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h4 style="text-align:center;">Home Icon</h4>

    <a href="/animes">🏠</a>
    <a href="/animes/create">➕</a>
</div>

<div class="main">

    <div class="topbar">
        <form action="/animes" method="GET">
           <input type="text" name="search" placeholder="Search...">
        </form>

        <span>
            👤 Admin
        </span>
    </div>

    <div class="content">
        @yield('content')
    </div>

</div>

</body>
</html>