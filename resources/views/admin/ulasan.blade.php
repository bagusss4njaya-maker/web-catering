<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Reports - Admin Panel</title>
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .btn-delete-review {
            background-color: #ef4444;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            margin-left: 10px;
        }
        .btn-delete-review:hover {
            background-color: #dc2626;
        }
    </style>
</head>
<body>

<header class="admin-topbar">
    <div class="admin-logo">Koki Panel</div>
    <div class="admin-user">
        {{ Auth::user()->name ?? 'Administrator' }}
    </div>
</header>

<div class="admin-container">

    <!-- SIDEBAR -->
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

    <!-- CONTENT -->
    <main class="admin-content">

        <h2 class="admin-title">Reports</h2>

        @if(session('success'))
            <div style="background-color: #d4edda; color: #155724; padding: 10px; margin-bottom: 20px; border-radius: 5px;">
                {{ session('success') }}
            </div>
        @endif

        <div class="admin-panel">

            <h3>Ulasan Pesanan (Semua User)</h3> <br>

            <div class="admin-review-list">

                @forelse($reviews as $review)
                <!-- REVIEW CARD -->
                <div class="admin-review-card">
                    <div class="admin-review-header">
                        <div>
                            <h4>{{ $review->user->name ?? 'Unknown User' }}</h4>
                            <div class="admin-rating">
                                @for($i=0; $i<$review->rating; $i++) ★ @endfor
                                @for($i=$review->rating; $i<5; $i++) ☆ @endfor
                            </div>
                        </div>

                        <div class="admin-review-action">
                            <span class="admin-paket">{{ $review->order->menu ?? 'Menu dihapus' }}</span>
                            
                            <form action="{{ route('admin.reports.destroy', $review->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus ulasan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete-review">Hapus</button>
                            </form>
                        </div>
                    </div>

                    <p class="admin-review-text">
                        {{ $review->comment }}
                    </p>

                    <small>{{ $review->created_at->format('d M Y') }}</small>
                </div>
                @empty
                <div style="padding: 20px; text-align: center; color: #aaa;">
                    Belum ada ulasan masuk.
                </div>
                @endforelse

            </div>
        </div>

    </main>
</div>

</body>
</html>
