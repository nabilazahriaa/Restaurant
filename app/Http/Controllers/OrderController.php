<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Menu;
use App\Models\OrderDetail;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('customer')->latest()->get();
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $customers = Customer::all();
        $menus     = Menu::with('category')->where('status', 'available')->get();
        return view('orders.create', compact('customers', 'menus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name'  => 'required|string',
            'payment_method' => 'required|in:cash,transfer',
            'note'           => 'nullable|string',
            'menu_id'        => 'required|array',
            'menu_id.*'      => 'exists:menus,id',
            'qty'            => 'required|array',
            'qty.*'          => 'integer|min:1',
        ]);

        // Cek customer ada di database
        $customer = Customer::where('name', $request->customer_name)->first();

        if (!$customer) {
            return back()
                ->withInput()
                ->withErrors([
                    'customer_name' => 'Data atas nama "' . $request->customer_name . '" tidak ditemukan!'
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
            'customer_id'    => $customer->id,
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

        return redirect()->route('orders.index')
                        ->with('success', 'Order berhasil dibuat!');
    }

    public function edit($id)
    {
        $order = Order::with('orderDetails.menu', 'customer')->findOrFail($id);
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