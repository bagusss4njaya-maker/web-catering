<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Reports - FreshCatering</title>
    <link rel="stylesheet" href="{{ asset('css/catering-dashboard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            width: 40%; 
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
        .modal input, .modal select, .modal textarea {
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
        .modal input:focus, .modal select:focus, .modal textarea:focus {
            border-color: #6366f1;
            background: rgba(255, 255, 255, 0.1);
        }
        .modal select option {
            background-color: #1e293b;
            color: #fff;
        }
        .btn-primary {
            background: rgba(99,102,241,0.85);
            border: none;
            color: #fff;
            padding: 10px 18px;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            width: 100%;
        }
        .btn-primary:hover {
            background: rgba(99,102,241,1);
        }
        .rating-stars {
            color: #fbbf24;
            font-size: 1.2rem;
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

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <a href="/dashboard">Dashboard</a>
        <a href="/menu">Menu</a>
        <a href="{{ route('orders.index') }}">Orders</a>
        <a class="active" href="/reports">Reports</a>
        @auth
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        @endauth
    </aside>

    <!-- MAIN -->
    <main class="main">

        <h2 class="page-title">Reports</h2>

        @if(session('success'))
            <div style="background-color: rgba(74, 222, 128, 0.2); color: #4ade80; padding: 15px; margin-bottom: 20px; border-radius: 10px; border: 1px solid rgba(74, 222, 128, 0.3);">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div style="background-color: rgba(248, 113, 113, 0.2); color: #f87171; padding: 15px; margin-bottom: 20px; border-radius: 10px; border: 1px solid rgba(248, 113, 113, 0.3);">
                {{ session('error') }}
            </div>
        @endif

        <!-- REVIEW / REPORT -->
        <div class="panel">
            <h3>
                Ulasan Pesanan (Status: Selesai)
                @auth
                    @if($eligibleOrders->count() > 0)
                        <button class="btn-tambah" onclick="openModal('createReviewModal')">Beri Ulasan</button>
                    @else
                        <button class="btn-tambah" style="opacity:0.5; cursor:not-allowed;" title="Tidak ada pesanan selesai yang belum diulas">Beri Ulasan</button>
                    @endif
                @else
                     <a href="{{ route('login') }}" class="btn-tambah" style="text-decoration:none; text-align:center; padding: 8px 15px; font-size:14px;">Login untuk Ulasan</a>
                @endauth
            </h3>

            <div class="review-list">
                @forelse($reviews as $review)
                <div class="review-card">
                    <div class="review-header">
                        <div>
                            <h4>{{ $review->order->menu }}</h4>
                            <div class="rating">
                                @for($i=0; $i<$review->rating; $i++) ★ @endfor
                                @for($i=$review->rating; $i<5; $i++) ☆ @endfor
                            </div>
                        </div>
                        <div class="paket">
                            {{ $review->created_at->format('d M Y') }}
                            <div class="paket-action">
                                <button class="btn-edit" onclick="editReview({{ $review }})">
                                    <i class="fa-solid fa-pen"></i> Edit
                                </button>
                                <form action="{{ route('reviews.destroy', $review->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus ulasan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">
                                        <i class="fa-solid fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <p class="review-text">
                        {{ $review->comment }}
                    </p>
                </div>
                @empty
                <div style="text-align:center; padding: 30px; color: #94a3b8;">
                    Belum ada ulasan yang Anda berikan.
                </div>
                @endforelse
            </div>
        </div>

    </main>
</div>

<!-- Modal Create Review -->
<div id="createReviewModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('createReviewModal')">&times;</span>
        <h2>Beri Ulasan</h2>
        <br>
        <form action="{{ route('reviews.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Pilih Pesanan</label>
                <select name="order_id" required>
                    <option value="" disabled selected>-- Pilih Pesanan --</option>
                    @foreach($eligibleOrders as $order)
                        <option value="{{ $order->id }}">
                            {{ $order->menu }} (Qty: {{ $order->quantity }}) - {{ $order->created_at->format('d M Y') }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Rating</label>
                <select name="rating" required>
                    <option value="5">⭐⭐⭐⭐⭐ (5)</option>
                    <option value="4">⭐⭐⭐⭐ (4)</option>
                    <option value="3">⭐⭐⭐ (3)</option>
                    <option value="2">⭐⭐ (2)</option>
                    <option value="1">⭐ (1)</option>
                </select>
            </div>
            <div class="form-group">
                <label>Komentar</label>
                <textarea name="comment" rows="4" required placeholder="Tulis pengalaman Anda..."></textarea>
            </div>
            <button type="submit" class="btn-primary">Kirim Ulasan</button>
        </form>
    </div>
</div>

<!-- Modal Edit Review -->
<div id="editReviewModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('editReviewModal')">&times;</span>
        <h2>Edit Ulasan</h2>
        <br>
        <form id="editReviewForm" action="" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Rating</label>
                <select name="rating" id="edit_rating" required>
                    <option value="5">⭐⭐⭐⭐⭐ (5)</option>
                    <option value="4">⭐⭐⭐⭐ (4)</option>
                    <option value="3">⭐⭐⭐ (3)</option>
                    <option value="2">⭐⭐ (2)</option>
                    <option value="1">⭐ (1)</option>
                </select>
            </div>
            <div class="form-group">
                <label>Komentar</label>
                <textarea name="comment" id="edit_comment" rows="4" required></textarea>
            </div>
            <button type="submit" class="btn-primary">Update Ulasan</button>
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

function editReview(review) {
    document.getElementById('edit_rating').value = review.rating;
    document.getElementById('edit_comment').value = review.comment;
    
    // Set form action dynamically
    document.getElementById('editReviewForm').action = "/reviews/" + review.id;
    
    openModal('editReviewModal');
}

window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = "none";
    }
}
</script>

</body>
</html>
