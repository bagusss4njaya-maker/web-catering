<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
</head>
<body>

<header class="admin-topbar">
    <div class="admin-logo">Koki Panel</div>

    <div class="admin-user">
        {{ Auth::user()->name ?? 'Administrator' }}
    </div>
</header>

<div class="admin-container">
    <aside class="admin-sidebar">
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Users</a>
        <a href="{{ route('admin.menus.index') }}" class="{{ request()->routeIs('admin.menus.*') ? 'active' : '' }}">Menu</a>
        <a href="{{ route('admin.pesanan') }}" class="{{ request()->routeIs('admin.pesanan') ? 'active' : '' }}">Orders</a>
        <a href="{{ route('admin.reports') }}" class="{{ request()->routeIs('admin.reports') ? 'active' : '' }}">Reports</a>
        
        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </aside>

    <main class="admin-content">

        <h2 class="admin-title">Dashboard Admin</h2>

        <div class="admin-stats">
        </div>

        <div class="admin-panel">
            <div class="admin-panel-header">
                <h3>Pesanan Terbaru</h3>
            </div>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Pelanggan</th>
                        <th>Menu</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>

                <tbody>
    @forelse($orders as $order)
        <tr>
            <td>{{ $order->customer }}</td>
            <td>{{ $order->menu }}</td>
            <td>{{ $order->quantity }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="3">Belum ada pesanan.</td>
        </tr>
    @endforelse
</tbody>

            </table>
        </div>

    </main>
</div>

</body>
</html>
