<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    // USER: Halaman Reports (List Ulasan Saya + Form Tambah)
    public function index()
    {
        if (!Auth::check()) {
            return view('user.reports', [
                'reviews' => collect([]), 
                'eligibleOrders' => collect([])
            ]);
        }

        $user = Auth::user();
        
        // Ambil ulasan milik user ini
        $reviews = Review::where('user_id', $user->id)
                         ->with('order')
                         ->latest()
                         ->get();

        // Ambil pesanan 'selesai' milik user ini yang BELUM diulas
        // Cek berdasarkan user_id (utamakan) atau customer name (legacy support)
        $reviewedOrderIds = $reviews->pluck('order_id')->toArray();
        
        $eligibleOrders = Order::where(function($query) use ($user) {
                                    $query->where('user_id', $user->id)
                                          ->orWhere('customer', $user->name);
                               })
                               ->where('status', 'done')
                               ->whereNotIn('id', $reviewedOrderIds)
                               ->get();

        return view('user.reports', compact('reviews', 'eligibleOrders'));
    }

    // USER: Simpan Ulasan Baru
    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string',
        ]);

        // Verifikasi kepemilikan pesanan (berdasarkan user_id atau nama customer)
        $order = Order::findOrFail($request->order_id);
        
        $isOwner = ($order->user_id === Auth::id()) || ($order->customer === Auth::user()->name);
        
        if (!$isOwner) {
             return redirect()->back()->with('error', 'Anda tidak berhak mengulas pesanan ini.');
        }

        Review::create([
            'user_id' => Auth::id(),
            'order_id' => $request->order_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->back()->with('success', 'Ulasan berhasil dikirim.');
    }

    // USER: Update Ulasan
    public function update(Request $request, Review $review)
    {
        // Pastikan ulasan milik user yang sedang login
        if ($review->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string',
        ]);

        $review->update([
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->back()->with('success', 'Ulasan berhasil diperbarui.');
    }

    // USER: Hapus Ulasan
    public function destroy(Review $review)
    {
        if ($review->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
        $review->delete();
        return redirect()->back()->with('success', 'Ulasan berhasil dihapus.');
    }

    // ADMIN: Halaman Semua Ulasan
    public function adminIndex()
    {
        $reviews = Review::with(['user', 'order'])->latest()->get();
        return view('admin.ulasan', compact('reviews'));
    }

    // ADMIN: Hapus Ulasan
    public function adminDestroy($id)
    {
        $review = Review::findOrFail($id);
        $review->delete();
        return redirect()->back()->with('success', 'Ulasan berhasil dihapus.');
    }
}
