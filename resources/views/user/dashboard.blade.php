<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Katering</title>
    <link rel="stylesheet" href="{{ asset('../css/catering-dashboard.css') }}">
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
        <a href="/dashboard" class="active">Dashboard</a>
        <a href="/menu">Menu</a>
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

        <h2 class="page-title">Ringkasan Hari Ini</h2>

        <div class="panel">
            <div class="panel-header">
                <h3>Pesanan Terbaru</h3>
            </div>

            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Pelanggan</th>
                        <th>Menu</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
    @forelse($orders as $order)
        <tr>
            <td>{{ $order->customer }}</td>
            <td>{{ $order->menu }}</td>
            <td>{{ $order->quantity }}</td>
            <td class="status {{ $order->status }}">
                @if($order->status === 'pending') Menunggu
                @elseif($order->status === 'process') Diproses
                @else Selesai
                @endif
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="4">Belum ada pesanan.</td>
        </tr>
    @endforelse
</tbody>

            </table>
        </div>

    </main>
</div>

</body>
</html>
