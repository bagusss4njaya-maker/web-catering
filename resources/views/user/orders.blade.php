<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Orders - FreshCatering</title>
    <link rel="stylesheet" href="{{ asset('css/catering-dashboard.css') }}">
    <style>
        /* Modal Styles */
        .modal {
            display: none; 
            position: fixed; 
            z-index: 1000; 
            left: 0;
            top: 0;
            width: 100%; 
            height: 100%; 
            overflow: hidden; 
            background-color: rgba(0,0,0,0.6); 
            backdrop-filter: blur(4px);
        }
        .modal-content {
            background: #1e293b; 
            color: #e5e7eb;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            padding: 25px;
            border: 1px solid rgba(255,255,255,0.1);
            width: 50%; 
            border-radius: 16px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.5);
        }
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        .close:hover,
        .close:focus {
            color: #fff;
            text-decoration: none;
            cursor: pointer;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #c7d2fe;
            font-size: 14px;
        }
        .modal input, .modal select {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            color: #fff;
            outline: none;
            transition: 0.3s;
            margin-bottom: 5px;
        }
        .modal input:focus, .modal select:focus {
            border-color: #6366f1;
            background: rgba(255, 255, 255, 0.1);
        }
    </style>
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

    <!-- SIDEBAR + MAIN SEKALIGUS -->
    <aside class="sidebar">
        <a href="/dashboard">Dashboard</a>
        <a href="/menu">Menu</a>
        <a class="active" href="{{ route('orders.index') }}">Orders</a>
        <a href="/reports">Reports</a>
        @auth
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        @endauth
    </aside>

    <main class="main">
        <h2 class="page-title">Daftar Pesanan</h2>

        <div class="panel">
            <h3>
                Pesanan
                @auth
                    <button class="btn-tambah" onclick="openModal('orderModal')">Tambah Pesanan</button> 
                @else
                    <a href="{{ route('login') }}" class="btn-tambah" style="text-decoration:none; text-align:center; padding: 8px 15px; font-size:14px;">Login untuk Pesan</a>
                @endauth
            </h3><br>

            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Pelanggan</th>
                        <th>Menu</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td>{{ $order->customer }}</td>
                        <td>{{ $order->menu }}</td>
                        <td>{{ $order->quantity }}</td>
                        <td>Rp{{ number_format($order->price,0,',','.') }}</td>
                        <td class="status {{ $order->status }}">
                            @if($order->status === 'pending')
                                Menunggu
                            @elseif($order->status === 'process')
                                Diproses
                            @else
                                Selesai
                            @endif
                        </td>

                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </main>
</div>

<!-- Modal Tambah Pesanan -->
<div id="orderModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('orderModal')">&times;</span>
        <h2>Buat Pesanan Baru</h2>
        <br>
        <form action="{{ route('orders.store') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label>Nama Pelanggan</label>
                <input class="input" type="text" name="customer" placeholder="Nama Pelanggan" required value="{{ Auth::user()->name ?? '' }}">
            </div>

            <div class="form-group">
                <label>Pilih Menu</label>
                <select class="input" name="menu" id="menu" required onchange="updatePrice()">
                    <option value="">-- Pilih Menu --</option>
                    @foreach($menus as $menu)
                        <option value="{{ $menu->name }}" data-price="{{ $menu->price }}" {{ request('menu') == $menu->name ? 'selected' : '' }}>
                            {{ $menu->name }} - Rp{{ number_format($menu->price, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Jumlah</label>
                <input class="input" type="number" name="quantity" placeholder="Jumlah" min="1" required oninput="updateTotal()" value="1">
            </div>

            <div class="form-group">
                <label>Total Harga</label>
                <input class="input" type="text" name="price" id="price" placeholder="Harga" readonly>
            </div>

            <button type="submit" class="btn-primary" style="width:100%">Simpan Pesanan</button>
        </form>
    </div>
</div>

<script>
function openModal(modalId) {
    document.getElementById(modalId).style.display = "block";
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = "none";
}

function updatePrice() {
    var menuSelect = document.getElementById('menu');
    var selectedOption = menuSelect.options[menuSelect.selectedIndex];
    var price = selectedOption.dataset.price || 0;
    var qty = document.querySelector('input[name="quantity"]').value || 1;
    document.getElementById('price').value = qty * price;
}

function updateTotal() {
    var qty = document.querySelector('input[name="quantity"]').value || 1;
    var menuSelect = document.getElementById('menu');
    var price = menuSelect.options[menuSelect.selectedIndex].dataset.price || 0;
    document.getElementById('price').value = qty * price;
}

// Auto update price on load if menu is selected
document.addEventListener('DOMContentLoaded', function() {
    if(document.getElementById('menu').value) {
        updatePrice();
        // Jika ada menu yang dipilih (dari tombol Pesan di menu), buka modal otomatis
        @if(request('menu'))
            openModal('orderModal');
        @endif
    }
});

// Close modal on outside click
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = "none";
    }
}
</script>

</body>
</html>