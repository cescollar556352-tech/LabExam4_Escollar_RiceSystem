<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentLog;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['order', 'processor'])->latest()->paginate(10);
        return view('payments.index', compact('payments'));
    }

    public function show(Payment $payment)
    {
        $payment->load(['order.menu', 'logs.processor', 'processor']);
        return view('payments.show', compact('payment'));
    }

    public function process(Request $request, Payment $payment)
    {
        $request->validate([
            'amount_given'   => 'required|numeric|min:0.01',
            'payment_method' => 'required|string|max:100',
            'remarks'        => 'nullable|string',
        ]);

        $amountGiven    = (float) $request->amount_given;
        $remaining      = (float) $payment->remaining_balance;
        $amountPaid     = min($amountGiven, $remaining);
        $changeGiven    = max(0, $amountGiven - $remaining);
        $newRemaining   = max(0, $remaining - $amountGiven);
        $totalPaid      = (float) $payment->amount_paid + $amountPaid;

        $status = 'Unpaid';
        if ($newRemaining <= 0) {
            $status = 'Paid';
        } elseif ($totalPaid > 0) {
            $status = 'Partial';
        }

        $payment->update([
            'amount_paid'       => $totalPaid,
            'amount_given'      => $amountGiven,
            'change_given'      => $changeGiven,
            'remaining_balance' => $newRemaining,
            'payment_status'    => $status,
            'payment_method'    => $request->payment_method,
            'remarks'           => $request->remarks,
            'processed_by'      => auth()->id(),
        ]);

        // Log the transaction
        PaymentLog::create([
            'payment_id'        => $payment->id,
            'order_id'          => $payment->order_id,
            'amount_paid'       => $amountPaid,
            'amount_given'      => $amountGiven,
            'change_given'      => $changeGiven,
            'remaining_balance' => $newRemaining,
            'payment_status'    => $status,
            'remarks'           => $request->remarks,
            'processed_by'      => auth()->id(),
        ]);

        // Update order status if paid
        if ($status === 'Paid') {
            $payment->order->update(['status' => 'Completed']);
        }

        return redirect()->route('payments.show', $payment)->with('success', 'Payment processed. Change: ₱' . number_format($changeGiven, 2));
    }

    public function history(Request $request)
    {
        $query = PaymentLog::with(['order.menu', 'processor'])->latest();

        if ($request->filled('customer')) {
            $query->whereHas('order', fn($q) => $q->where('customer_name', 'like', '%' . $request->customer . '%'));
        }
        if ($request->filled('order_number')) {
            $query->whereHas('order', fn($q) => $q->where('order_number', $request->order_number));
        }

        $logs = $query->paginate(15)->withQueryString();
        return view('payments.history', compact('logs'));
    }
}
