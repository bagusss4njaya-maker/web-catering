<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Menu Catering - Admin</title>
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
            overflow: auto; 
            background-color: rgba(0,0,0,0.6); 
            backdrop-filter: blur(4px);
        }
        .modal-content {
            background: #1e293b; /* Dark background matching theme */
            color: #e5e7eb;
            margin: 10% auto; 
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
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            color: #fff;
            outline: none;
            transition: 0.3s;
        }
        .form-group input:focus, .form-group textarea:focus {
            border-color: #6366f1;
            background: rgba(255, 255, 255, 0.1);
        }
        /* Button styles for Modal only */
        .modal .btn-primary {
            background-color: rgba(99,102,241,0.8);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            font-size: 15px;
            transition: 0.3s;
        }
        .modal .btn-primary:hover {
            background-color: rgba(99,102,241,1);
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

        <h2 class="admin-title">Manajemen Menu Catering</h2>
        
        @if(session('success'))
            <div style="background-color: #d4edda; color: #155724; padding: 10px; margin-bottom: 20px; border-radius: 5px;">
                {{ session('success') }}
            </div>
        @endif

        <div class="users-card">
            <div class="users-header">
                <h3>Daftar Menu</h3>
                <button class="btn-add" onclick="openModal('createModal')">+ Tambah Menu</button>
            </div>

            <table class="users-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Menu</th>
                        <th>Deskripsi</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($menus as $index => $menu)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $menu->name }}</td>
                        <td>{{ $menu->description }}</td>
                        <td>Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                        <td>
                            <button class="btn-edit" onclick="openEditModal({{ $menu }})">Edit</button>
                            <form action="{{ route('admin.menus.destroy', $menu->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </main>
</div>

<!-- Create Modal -->
<div id="createModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('createModal')">&times;</span>
        <h2>Tambah Menu Baru</h2>
        <form action="{{ route('admin.menus.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Nama Menu</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label>Harga</label>
                <input type="number" name="price" required>
            </div>
            <button type="submit" class="btn-primary">Simpan</button>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('editModal')">&times;</span>
        <h2>Edit Menu</h2>
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Nama Menu</label>
                <input type="text" name="name" id="edit_name" required>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description" id="edit_description" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label>Harga</label>
                <input type="number" name="price" id="edit_price" required>
            </div>
            <button type="submit" class="btn-primary">Update</button>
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

    function openEditModal(menu) {
        document.getElementById('edit_name').value = menu.name;
        document.getElementById('edit_description').value = menu.description;
        document.getElementById('edit_price').value = menu.price;
        
        // Update form action
        var form = document.getElementById('editForm');
        form.action = "/admin/menus/" + menu.id;
        
        openModal('editModal');
    }

    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = "none";
        }
    }
</script>

</body>
</html>