@extends('layouts.app')
@section('title', 'Order Summary')

@section('content')
<div class="flex items-center justify-between mb-6">
    <p class="text-gray-500">All customer orders and their status</p>
    <a href="{{ route('orders.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center gap-2">
        <i class="fas fa-plus"></i> New Order
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-4 py-3 text-left text-gray-600">Order #</th>
                <th class="px-4 py-3 text-left text-gray-600">Customer</th>
                <th class="px-4 py-3 text-left text-gray-600">Product</th>
                <th class="px-4 py-3 text-left text-gray-600">Qty (kg)</th>
                <th class="px-4 py-3 text-left text-gray-600">Total Cost</th>
                <th class="px-4 py-3 text-left text-gray-600">Order Status</th>
                <th class="px-4 py-3 text-left text-gray-600">Payment</th>
                <th class="px-4 py-3 text-left text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($orders as $order)
            @php
                $sc = ['Pending'=>'yellow','Processing'=>'blue','Completed'=>'green'];
                $pc = ['Unpaid'=>'red','Partial'=>'orange','Paid'=>'green'];
                $payStatus = $order->payment->payment_status ?? 'Unpaid';
            @endphp
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-mono text-xs">{{ $order->order_number }}</td>
                <td class="px-4 py-3">
                    <div class="font-medium">{{ $order->customer_name }}</div>
                    @if($order->customer_contact)<div class="text-xs text-gray-400">{{ $order->customer_contact }}</div>@endif
                </td>
                <td class="px-4 py-3">{{ $order->menu->name }}</td>
                <td class="px-4 py-3">{{ number_format($order->quantity_kg, 2) }} kg</td>
                <td class="px-4 py-3 font-semibold text-green-700">₱{{ number_format($order->total_cost, 2) }}</td>
                <td class="px-4 py-3">
                    <form method="POST" action="{{ route('orders.status', $order) }}">
                        @csrf @method('PATCH')
                        <select name="status" onchange="this.form.submit()"
                            class="text-xs border rounded px-2 py-1 bg-{{ $sc[$order->status] ?? 'gray' }}-50 text-{{ $sc[$order->status] ?? 'gray' }}-700">
                            <option value="Pending" {{ $order->status === 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Processing" {{ $order->status === 'Processing' ? 'selected' : '' }}>Processing</option>
                            <option value="Completed" {{ $order->status === 'Completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                    </form>
                </td>
                <td class="px-4 py-3">
                    <span class="px-2 py-1 rounded-full text-xs bg-{{ $pc[$payStatus] ?? 'gray' }}-100 text-{{ $pc[$payStatus] ?? 'gray' }}-700">
                        {{ $payStatus }}
                    </span>
                </td>
                <td class="px-4 py-3 flex items-center gap-2">
                    <a href="{{ route('orders.show', $order) }}" class="text-blue-600 hover:underline text-xs"><i class="fas fa-eye"></i></a>
                    @if($order->payment)
                        <a href="{{ route('payments.show', $order->payment) }}" class="text-green-600 hover:underline text-xs"><i class="fas fa-money-bill"></i></a>
                    @endif
                    <form method="POST" action="{{ route('orders.destroy', $order) }}" onsubmit="return confirm('Delete order?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-500 hover:underline text-xs"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" class="px-4 py-8 text-center text-gray-400">No orders found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-5 py-3 border-t">{{ $orders->links() }}</div>
</div>
@endsection
