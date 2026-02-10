<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function dashboard()
    {
        // ambil 10 pesanan terbaru
        $orders = Order::orderBy('created_at', 'desc')->take(10)->get();

        return view('admin.dashboard', compact('orders'));
    }

//     // Halaman orders admin
//     public function adminDashboard()
// {
//     $orders = Order::orderBy('created_at', 'desc')->get();
//     return view('admin.pesanan', compact('orders')); // <-- nama view sesuai keinginan
// }


//     // Update status pesanan admin via AJAX
//     public function updateStatus(Request $request, $id)
//     {
//         $order = Order::findOrFail($id);
//         $order->status = $request->status;
//         $order->save();

//         return response()->json(['success' => true]);
//     }
}
