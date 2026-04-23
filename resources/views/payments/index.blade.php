@extends('layouts.app')
@section('title', 'Payments')

@section('content')
<div class="flex items-center justify-between mb-6">
    <p class="text-gray-500">All payment records</p>
    <a href="{{ route('payments.history') }}" class="text-sm text-green-600 hover:underline flex items-center gap-1">
        <i class="fas fa-history"></i> Transaction History
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-4 py-3 text-left text-gray-600">Order #</th>
                <th class="px-4 py-3 text-left text-gray-600">Customer</th>
                <th class="px-4 py-3 text-left text-gray-600">Amount Due</th>
                <th class="px-4 py-3 text-left text-gray-600">Paid</th>
                <th class="px-4 py-3 text-left text-gray-600">Balance</th>
                <th class="px-4 py-3 text-left text-gray-600">Status</th>
                <th class="px-4 py-3 text-left text-gray-600">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($payments as $payment)
            @php $pc = ['Unpaid'=>'red','Partial'=>'orange','Paid'=>'green']; @endphp
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-mono text-xs">{{ $payment->order->order_number }}</td>
                <td class="px-4 py-3">{{ $payment->order->customer_name }}</td>
                <td class="px-4 py-3 font-semibold">₱{{ number_format($payment->amount_due, 2) }}</td>
                <td class="px-4 py-3 text-green-700">₱{{ number_format($payment->amount_paid, 2) }}</td>
                <td class="px-4 py-3 text-red-600">₱{{ number_format($payment->remaining_balance, 2) }}</td>
                <td class="px-4 py-3">
                    <span class="px-2 py-1 rounded-full text-xs bg-{{ $pc[$payment->payment_status] ?? 'gray' }}-100 text-{{ $pc[$payment->payment_status] ?? 'gray' }}-700">
                        {{ $payment->payment_status }}
                    </span>
                </td>
                <td class="px-4 py-3">
                    <a href="{{ route('payments.show', $payment) }}" class="text-blue-600 hover:underline text-xs">
                        {{ $payment->payment_status === 'Paid' ? 'View' : 'Process' }}
                    </a>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="px-4 py-8 text-center text-gray-400">No payment records found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-5 py-3 border-t">{{ $payments->links() }}</div>
</div>
@endsection
