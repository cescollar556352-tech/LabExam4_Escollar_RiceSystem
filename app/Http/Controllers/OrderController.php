<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['menu', 'payment', 'creator'])->latest()->paginate(10);
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $menus = Menu::available()->get();
        return view('orders.create', compact('menus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_contact' => 'nullable|string|max:50',
            'menu_id'          => 'required|exists:menus,id',
            'quantity_kg'      => 'required|numeric|min:0.1',
            'notes'            => 'nullable|string',
        ]);

        $menu = Menu::findOrFail($validated['menu_id']);
        $validated['price_per_kilo'] = $menu->price_per_kilo;
        $validated['total_cost']     = $validated['quantity_kg'] * $menu->price_per_kilo;
        $validated['created_by']     = auth()->id();

        $order = Order::create($validated);

        // Auto-create payment record
        Payment::create([
            'order_id'          => $order->id,
            'amount_due'        => $order->total_cost,
            'remaining_balance' => $order->total_cost,
            'payment_status'    => 'Unpaid',
            'processed_by'      => auth()->id(),
        ]);

        return redirect()->route('orders.index')->with('success', 'Order created successfully. Order #' . $order->order_number);
    }

    public function show(Order $order)
    {
        $order->load(['menu', 'payment', 'paymentLogs.processor', 'creator']);
        return view('orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:Pending,Processing,Completed',
        ]);

        $order->update(['status' => $request->status]);

        // When order is marked Completed, auto-mark payment as Paid
        if ($request->status === 'Completed' && $order->payment) {
            $payment = $order->payment;
            if ($payment->payment_status !== 'Paid') {
                $payment->update([
                    'amount_paid'       => $payment->amount_due,
                    'remaining_balance' => 0,
                    'payment_status'    => 'Paid',
                ]);
            }
        }

        return back()->with('success', 'Order status updated.');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Order deleted.');
    }
}