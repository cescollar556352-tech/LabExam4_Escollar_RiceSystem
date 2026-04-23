<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOrders    = Order::count();
        $pendingOrders  = Order::where('status', 'Pending')->count();
        $completedOrders= Order::where('status', 'Completed')->count();
        $totalRevenue   = Payment::where('payment_status', 'Paid')->sum('amount_paid');
        $unpaidOrders   = Payment::where('payment_status', 'Unpaid')->count();
        $recentOrders   = Order::with(['menu', 'payment'])->latest()->take(5)->get();
        $availableMenus = Menu::available()->count();

        return view('dashboard', compact(
            'totalOrders', 'pendingOrders', 'completedOrders',
            'totalRevenue', 'unpaidOrders', 'recentOrders', 'availableMenus'
        ));
    }
}
