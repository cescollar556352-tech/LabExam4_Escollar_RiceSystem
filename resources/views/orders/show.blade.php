@extends('layouts.app')
@section('title', 'Order Details')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h2 class="text-lg font-bold text-gray-800">{{ $order->order_number }}</h2>
                <p class="text-sm text-gray-500">{{ $order->created_at->format('F d, Y h:i A') }}</p>
            </div>
            @php $sc = ['Pending'=>'yellow','Processing'=>'blue','Completed'=>'green']; @endphp
            <span class="px-3 py-1 rounded-full text-sm bg-{{ $sc[$order->status] ?? 'gray' }}-100 text-{{ $sc[$order->status] ?? 'gray' }}-700 font-medium">
                {{ $order->status }}
            </span>
        </div>

        <div class="grid grid-cols-2 gap-4 text-sm">
            <div><span class="text-gray-500">Customer:</span> <span class="font-medium">{{ $order->customer_name }}</span></div>
            <div><span class="text-gray-500">Contact:</span> {{ $order->customer_contact ?? '-' }}</div>
            <div><span class="text-gray-500">Product:</span> <span class="font-medium">{{ $order->menu->name }}</span></div>
            <div><span class="text-gray-500">Type:</span> {{ $order->menu->type }}</div>
            <div><span class="text-gray-500">Quantity:</span> {{ number_format($order->quantity_kg, 2) }} kg</div>
            <div><span class="text-gray-500">Price/kg:</span> ₱{{ number_format($order->price_per_kilo, 2) }}</div>
        </div>

        <div class="mt-4 bg-green-50 rounded-lg p-4 flex justify-between items-center">
            <span class="text-gray-700 font-semibold">Total Cost ({{ number_format($order->quantity_kg,2) }} kg × ₱{{ number_format($order->price_per_kilo,2) }})</span>
            <span class="text-2xl font-bold text-green-700">₱{{ number_format($order->total_cost, 2) }}</span>
        </div>

        @if($order->notes)
        <div class="mt-4 text-sm text-gray-600"><span class="font-medium">Notes:</span> {{ $order->notes }}</div>
        @endif
    </div>

    {{-- Payment Summary --}}
    @if($order->payment)
    @php
        $p = $order->payment;
        $pc = ['Unpaid'=>'red','Partial'=>'orange','Paid'=>'green'];
    @endphp
    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-semibold text-gray-700">Payment Summary</h3>
            <span class="px-3 py-1 rounded-full text-sm bg-{{ $pc[$p->payment_status] ?? 'gray' }}-100 text-{{ $pc[$p->payment_status] ?? 'gray' }}-700 font-medium">
                {{ $p->payment_status }}
            </span>
        </div>
        <div class="grid grid-cols-2 gap-3 text-sm">
            <div class="bg-gray-50 rounded p-3"><p class="text-gray-500">Amount Due</p><p class="font-bold text-gray-800">₱{{ number_format($p->amount_due, 2) }}</p></div>
            <div class="bg-gray-50 rounded p-3"><p class="text-gray-500">Amount Paid</p><p class="font-bold text-green-700">₱{{ number_format($p->amount_paid, 2) }}</p></div>
            <div class="bg-gray-50 rounded p-3"><p class="text-gray-500">Change Given</p><p class="font-bold">₱{{ number_format($p->change_given, 2) }}</p></div>
            <div class="bg-red-50 rounded p-3"><p class="text-gray-500">Remaining Balance</p><p class="font-bold text-red-700">₱{{ number_format($p->remaining_balance, 2) }}</p></div>
        </div>
        @if($p->payment_status !== 'Paid')
        <a href="{{ route('payments.show', $p) }}" class="mt-4 inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm">
            <i class="fas fa-money-bill-wave"></i> Process Payment
        </a>
        @endif
    </div>
    @endif

    <div class="flex gap-3">
        <a href="{{ route('orders.index') }}" class="px-4 py-2 border rounded-lg text-sm text-gray-600 hover:bg-gray-50">
            <i class="fas fa-arrow-left mr-1"></i> Back to Orders
        </a>
    </div>
</div>
@endsection
