<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Orders - Admin Panel</title>
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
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

        /* Status Buttons */
        .btn-status {
            padding: 5px 10px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-status.pending {
            background: #f59e0b;
            color: #fff;
        }
        .btn-status.process {
            background: #3b82f6;
            color: #fff;
        }
        .btn-status.done {
            background: #10b981;
            color: #fff;
            cursor: default;
        }
        .btn-status:hover:not(.done) {
            opacity: 0.9;
        }

        /* Tombol Simpan Pesanan (Samakan dengan User) */
        .btn-primary {
            background: rgba(99,102,241,0.85);
            border: none;
            color: #fff;
            padding: 10px 18px;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-primary:hover {
            background: rgba(99,102,241,1);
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

        <h2 class="admin-title">Manajemen Orders</h2>
        
        @if(session('success'))
            <div style="background-color: #d4edda; color: #155724; padding: 10px; margin-bottom: 20px; border-radius: 5px;">
                {{ session('success') }}
            </div>
        @endif

        <div class="admin-panel">

            <!-- HEADER PANEL -->
            <div class="orders-header">
                <h3>Pesanan</h3>
                <button class="btn-tambah" onclick="openModal('orderModal')">+ Tambah Pesanan</button>
            </div>

            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Pelanggan</th>
                        <th>Menu</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                        <th>Status / Aksi</th>
                        <th>Hapus</th>
                    </tr>
                </thead>

                <tbody>
                @foreach($orders as $order)
                <tr>
                    <td>{{ $order->customer }}</td>
                    <td>{{ $order->menu }}</td>
                    <td>{{ $order->quantity }}</td>
                    <td>Rp{{ number_format($order->price,0,',','.') }}</td>
                    <td>
                        @if($order->status == 'pending')
                            <button class="btn-status pending" onclick="updateStatus({{ $order->id }}, 'process')">
                                Proses Pesanan
                            </button>
                        @elseif($order->status == 'process')
                            <button class="btn-status process" onclick="updateStatus({{ $order->id }}, 'done')">
                                Selesaikan
                            </button>
                        @else
                            <button class="btn-status done">
                                Selesai
                            </button>
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('admin.pesanan.destroy', $order->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus pesanan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-status" style="background: #ef4444; color: white;">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
                </tbody>

            </table>

        </div>

    </main>
</div>

<!-- Modal Tambah Pesanan (Admin) -->
<div id="orderModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('orderModal')">&times;</span>
        <h2>Buat Pesanan Baru (Offline)</h2>
        <br>
        <form action="{{ route('orders.store') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label>Nama Pelanggan</label>
                <input class="input" type="text" name="customer" placeholder="Nama Pelanggan" required>
            </div>

            <div class="form-group">
                <label>Pilih Menu</label>
                <select class="input" name="menu" id="menu" required onchange="updatePrice()">
                    <option value="">-- Pilih Menu --</option>
                    @foreach($menus as $menu)
                        <option value="{{ $menu->name }}" data-price="{{ $menu->price }}">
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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

function updateStatus(orderId, newStatus) {
    $.ajax({
        url: '/admin/pesanan/' + orderId + '/status',
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            status: newStatus
        },
        success: function(response){
            if(response.success){
                location.reload(); 
            }
        }
    });
}

// Close modal on outside click
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = "none";
    }
}
</script>

</body>
</html>