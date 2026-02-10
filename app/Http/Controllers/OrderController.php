<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Menu;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // Halaman dashboard user
    public function dashboard()
    {
        if (Auth::check()) {
            $orders = Order::where('user_id', Auth::id())->orderBy('created_at', 'desc')->take(5)->get();
        } else {
            $orders = collect([]);
        }
        return view('user.dashboard', compact('orders'));
    }

    // Halaman orders user
    public function index()
    {
        if (Auth::check()) {
            $orders = Order::where('user_id', Auth::id())->get();
        } else {
            $orders = collect([]);
        }
        $menus = Menu::all();
        return view('user.orders', compact('orders', 'menus'));
    }

    // Simpan pesanan baru user
    public function store(Request $request)
    {
        $request->validate([
            'customer' => 'required|string|max:255',
            'menu'     => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'price'    => 'required|integer|min:0',
        ]);

        Order::create([
            'user_id'  => Auth::id(), // Simpan ID user yang login
            'customer' => $request->customer,
            'menu'     => $request->menu,
            'quantity' => $request->quantity,
            'price'    => $request->price,
            'status'   => 'pending', // otomatis Menunggu
        ]);

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil ditambahkan!');
    }

    // Halaman ringkasan dashboard admin
    public function adminDashboardMain()
    {
        $orders = Order::orderBy('created_at', 'desc')->take(5)->get();
        return view('admin.dashboard', compact('orders'));
    }


    // Halaman tabel lengkap pesanan admin
    public function adminDashboard()
    {
        $orders = Order::orderBy('created_at','desc')->get();
        $menus = Menu::all();
        return view('admin.pesanan', compact('orders', 'menus'));
    }

    // Hapus pesanan admin
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();
        return redirect()->back()->with('success', 'Pesanan berhasil dihapus.');
    }

    // Update status pesanan
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return response()->json(['success' => true]);
    }

}
