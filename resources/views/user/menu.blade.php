<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Menu Catering</title>
    <link rel="stylesheet" href="{{ asset('css/catering-dashboard.css') }}">
</head>
<body>

<header class="topbar">
    <div class="logo">🍱 FreshFood</div>

    <div class="top-right">
        <span class="date">{{ date('l, d M Y') }}</span>
        @auth
            <div class="user">{{ Auth::user()->name }}</div>
        @else
            <a href="{{ route('login') }}" class="btn-glass">Login</a>
            <a href="{{ route('register') }}" class="btn-glass">Register</a>
        @endauth
    </div>
</header>

<div class="container">

    <aside class="sidebar">
        <a href="/dashboard">Dashboard</a>
        <a href="/menu" class="active">Menu</a>
        <a href="{{ route('orders.index') }}">Orders</a>
        <a href="/reports">Reports</a>
        @auth
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>       
        @endauth
    </aside>

    <main class="main">

        <h2 class="page-title">Daftar Menu Catering</h2>

        <div class="menu-grid">

            @foreach($menus as $menu)
            <div class="menu-card">
                <!-- <img src="..." alt="..."> Image removed as per request -->
                <div class="menu-info">
                    <h3>{{ $menu->name }}</h3>
                    <p>{{ $menu->description }}</p>
                    <span class="price">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                </div>
            </div>
            @endforeach

        </div>

    </main>
</div>

</body>
</html>
