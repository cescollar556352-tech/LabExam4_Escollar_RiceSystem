@extends('layouts.app')
@section('title', 'Transaction History')

@section('content')
{{-- Search Filters --}}
<div class="bg-white rounded-xl shadow p-4 mb-6">
    <form method="GET" action="{{ route('payments.history') }}" class="flex gap-4 items-end">
        <div class="flex-1">
            <label class="block text-sm text-gray-600 mb-1">Search by Customer</label>
            <input type="text" name="customer" value="{{ request('customer') }}" placeholder="Customer name..."
                class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-400 focus:outline-none">
        </div>
        <div class="flex-1">
            <label class="block text-sm text-gray-600 mb-1">Search by Order #</label>
            <input type="text" name="order_number" value="{{ request('order_number') }}" placeholder="ORD-..."
                class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-400 focus:outline-none">
        </div>
        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm">
            <i class="fas fa-search mr-1"></i> Search
        </button>
        @if(request()->hasAny(['customer','order_number']))
        <a href="{{ route('payments.history') }}" class="px-4 py-2 border rounded-lg text-sm text-gray-600 hover:bg-gray-50">Clear</a>
        @endif
    </form>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <div class="px-5 py-4 border-b flex items-center justify-between">
        <h3 class="font-semibold text-gray-700">All Transaction Logs</h3>
        <span class="text-sm text-gray-400">{{ $logs->total() }} records</span>
    </div>
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-4 py-3 text-left text-gray-600">Date & Time</th>
                <th class="px-4 py-3 text-left text-gray-600">Order #</th>
                <th class="px-4 py-3 text-left text-gray-600">Customer</th>
                <th class="px-4 py-3 text-left text-gray-600">Product</th>
                <th class="px-4 py-3 text-left text-gray-600">Paid</th>
                <th class="px-4 py-3 text-left text-gray-600">Given</th>
                <th class="px-4 py-3 text-left text-gray-600">Change</th>
                <th class="px-4 py-3 text-left text-gray-600">Balance</th>
                <th class="px-4 py-3 text-left text-gray-600">Status</th>
                <th class="px-4 py-3 text-left text-gray-600">Processed By</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($logs as $log)
            @php $pc = ['Unpaid'=>'red','Partial'=>'yellow','Paid'=>'green']; @endphp
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 text-xs text-gray-500 whitespace-nowrap">{{ $log->created_at->format('M d, Y h:i A') }}</td>
                <td class="px-4 py-3">
                    <a href="{{ route('orders.show', $log->order) }}" class="font-mono text-xs text-blue-600 hover:underline">
                        {{ $log->order->order_number }}
                    </a>
                </td>
                <td class="px-4 py-3">{{ $log->order->customer_name }}</td>
                <td class="px-4 py-3 text-gray-600">{{ $log->order->menu->name ?? '-' }}</td>
                <td class="px-4 py-3 font-semibold text-green-700">₱{{ number_format($log->amount_paid, 2) }}</td>
                <td class="px-4 py-3">₱{{ number_format($log->amount_given, 2) }}</td>
                <td class="px-4 py-3 text-blue-700">₱{{ number_format($log->change_given, 2) }}</td>
                <td class="px-4 py-3 text-red-600">₱{{ number_format($log->remaining_balance, 2) }}</td>
                <td class="px-4 py-3">
                    <span class="px-2 py-0.5 rounded-full text-xs bg-{{ $pc[$log->payment_status] ?? 'gray' }}-100 text-{{ $pc[$log->payment_status] ?? 'gray' }}-700">
                        {{ $log->payment_status }}
                    </span>
                </td>
                <td class="px-4 py-3 text-gray-600">{{ $log->processor->name ?? '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="10" class="px-4 py-8 text-center text-gray-400">No transaction logs found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-5 py-3 border-t">{{ $logs->links() }}</div>
</div>
@endsection
