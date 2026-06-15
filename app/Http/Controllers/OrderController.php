<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Models\Menu;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user')->latest()->get();
        return view('orders.index', compact('orders'));
    }

    public function pesananSaya()
    {
        $orders = Order::with('orderDetails.menu')
                    ->where('user_id', Auth::user()->id)
                    ->latest()
                    ->get();

        return view('orders.pesanan_saya', compact('orders'));
    }

    public function create()
    {
        $user   = User::all();
        $menus  = Menu::with('category')->where('status', 'available')->get();
        return view('orders.create', compact('user', 'menus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_name'      => 'required|string',
            'payment_method' => 'required|in:cash,transfer',
            'note'           => 'nullable|string',
            'menu_id'        => 'required|array',
            'menu_id.*'      => 'exists:menus,id',
            'qty'            => 'required|array',
            'qty.*'          => 'integer|min:1',
        ]);

        // Cek user ada di database
        $user = User::where('name', $request->user_name)->first();

        if (!$user) {
            return back()
                ->withInput()
                ->withErrors([
                    'user_name' => 'Data atas nama "' . $request->user_name . '" tidak ditemukan!'
                ]);
        }

        // Hitung total price
        $totalPrice = 0;
        foreach ($request->menu_id as $index => $menuId) {
            $menu        = Menu::find($menuId);
            $totalPrice += $menu->price * $request->qty[$index];
        }

        // Simpan order
        $order = Order::create([
            'user_id'        => $user->id,
            'order_code'     => 'ORD-' . strtoupper(uniqid()),
            'total_price'    => $totalPrice,
            'status'         => 'pending',
            'payment_status' => 'unpaid',
            'payment_method' => $request->payment_method,
            'note'           => $request->note,
        ]);

        // Simpan order details
        foreach ($request->menu_id as $index => $menuId) {
            $menu = Menu::find($menuId);
            $qty  = $request->qty[$index];

            OrderDetail::create([
                'order_id' => $order->id,
                'menu_id'  => $menuId,
                'quantity' => $qty,        
                'price'    => $menu->price,
                'subtotal' => $menu->price * $qty,
            ]);
        }

        if(Auth::user()->role == 'admin') {
            return redirect()->route('orders.index')
                             ->with('success', 'Order berhasil dibuat!');
        } else {
            return redirect()->route('pesanan.saya')
                             ->with('success', 'Order berhasil dibuat!');
        }
    }

    public function edit($id)
    {
        $order = Order::with('orderDetails.menu', 'user')->findOrFail($id);
        return view('orders.edit', compact('order'));
    }

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'status'         => 'required|in:pending,completed,cancelled',
            'payment_status' => 'required|in:unpaid,paid',
            'note'           => 'nullable|string',
        ]);

        $order->update([
            'status'         => $request->status,
            'payment_status' => $request->payment_status,
            'note'           => $request->note,
        ]);

        return redirect()->route('orders.index')
                         ->with('success', 'Order berhasil diupdate!');
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return redirect()->route('orders.index')
                         ->with('success', 'Order berhasil dihapus!');
    }
}