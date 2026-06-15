<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index() 
    {
        $user = auth()->user();

        //data buat admin
        if ($user->role === 'admin') 
        {
            $totalMenu      = Menu::count();
            $totalUser      = User::count();
            $totalOrder     = Order::count();
            $totalRevenue   = Order::where('payment_status', 'paid')->sum('total_price');

        //Data grafik 7 hari
            $dailyOrders = Order::selectRaw('DATE(created_at) as date, count(*) as total')
                ->groupBy('date')
                ->orderBy('date', 'desc')
                ->limit(7)
                ->get();

            return view('auth.dashboard', compact('totalMenu', 'totalUser', 'totalOrder', 'totalRevenue', 'dailyOrders'));
        
        } else {
            //data pembeli
            $orders = Order::with(['orderDetails.menu'])
                ->where('user_id', $user->id)
                ->latest()
                ->get();

            $totalSpent     = $orders->where('payment_status', 'paid')->sum('total_price');
            $totalOrders    = $orders->count();
            $pendingOrders  = $orders->where('status', 'pending')->count();

            return view('auth.dashboard', compact('orders', 'totalSpent', 'totalOrders', 'pendingOrders', 'user'));
        }
    }
}
