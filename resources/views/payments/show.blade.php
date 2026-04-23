@extends('layouts.app')
@section('title', 'Process Payment')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- Order Summary --}}
    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="font-semibold text-gray-700 mb-3">Order Summary</h3>
        <div class="grid grid-cols-3 gap-4 text-sm">
            <div><span class="text-gray-500">Order #</span><p class="font-mono font-medium">{{ $payment->order->order_number }}</p></div>
            <div><span class="text-gray-500">Customer</span><p class="font-medium">{{ $payment->order->customer_name }}</p></div>
            <div><span class="text-gray-500">Product</span><p>{{ $payment->order->menu->name }}</p></div>
            <div><span class="text-gray-500">Quantity</span><p>{{ number_format($payment->order->quantity_kg, 2) }} kg</p></div>
            <div><span class="text-gray-500">Price/kg</span><p>₱{{ number_format($payment->order->price_per_kilo, 2) }}</p></div>
            <div><span class="text-gray-500">Total</span><p class="font-bold text-green-700 text-lg">₱{{ number_format($payment->order->total_cost, 2) }}</p></div>
        </div>
    </div>

    {{-- Payment Status --}}
    @php $pc = ['Unpaid'=>'red','Partial'=>'yellow','Paid'=>'green']; @endphp
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow p-4 text-center">
            <p class="text-xs text-gray-500">Amount Due</p>
            <p class="text-xl font-bold text-gray-800">₱{{ number_format($payment->amount_due, 2) }}</p>
        </div>
        <div class="bg-green-50 rounded-xl shadow p-4 text-center">
            <p class="text-xs text-gray-500">Amount Paid</p>
            <p class="text-xl font-bold text-green-700">₱{{ number_format($payment->amount_paid, 2) }}</p>
        </div>
        <div class="bg-blue-50 rounded-xl shadow p-4 text-center">
            <p class="text-xs text-gray-500">Change Given</p>
            <p class="text-xl font-bold text-blue-700">₱{{ number_format($payment->change_given, 2) }}</p>
        </div>
        <div class="bg-red-50 rounded-xl shadow p-4 text-center">
            <p class="text-xs text-gray-500">Remaining Balance</p>
            <p class="text-xl font-bold text-red-700">₱{{ number_format($payment->remaining_balance, 2) }}</p>
        </div>
    </div>

    {{-- Process Payment Form --}}
    @if($payment->payment_status !== 'Paid')
    <div class="bg-white rounded-xl shadow p-6" x-data="paymentForm({{ $payment->remaining_balance }})">
        <h3 class="font-semibold text-gray-700 mb-4">Process Payment</h3>

        @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-300 text-red-700 rounded-lg p-3 text-sm">
                <ul class="list-disc list-inside">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <form method="POST" action="{{ route('payments.process', $payment) }}" class="space-y-4">
            @csrf

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Amount Given (₱) <span class="text-red-500">*</span></label>
                    <input type="number" name="amount_given" step="0.01" min="0.01" required
                        x-model="amountGiven" @input="calculate()"
                        class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-400 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Payment Method <span class="text-red-500">*</span></label>
                    <select name="payment_method" required class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-400 focus:outline-none">
                        <option value="Cash">Cash</option>
                        <option value="GCash">GCash</option>
                        <option value="Bank Transfer">Bank Transfer</option>
                    </select>
                </div>
            </div>

            {{-- Live Change Calculation --}}
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 grid grid-cols-3 gap-4 text-center" x-show="amountGiven > 0">
                <div>
                    <p class="text-xs text-gray-500">Balance to Pay</p>
                    <p class="font-bold text-gray-700">₱{{ number_format($payment->remaining_balance, 2) }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Amount Given</p>
                    <p class="font-bold text-blue-700" x-text="'₱' + parseFloat(amountGiven || 0).toFixed(2)"></p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Change</p>
                    <p class="font-bold text-green-700 text-lg" x-text="'₱' + change.toFixed(2)"></p>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Remarks</label>
                <input type="text" name="remarks" class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-400 focus:outline-none">
            </div>

            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg text-sm">
                <i class="fas fa-check-circle mr-1"></i> Confirm Payment
            </button>
        </form>
    </div>
    @else
    <div class="bg-green-50 border border-green-300 rounded-xl p-4 text-center text-green-700 font-semibold">
        <i class="fas fa-check-circle mr-2"></i> This order has been fully paid.
    </div>
    @endif

    {{-- Payment Logs --}}
    @if($payment->logs->count())
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <div class="px-5 py-4 border-b"><h3 class="font-semibold text-gray-700">Payment Log</h3></div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-gray-600">Date</th>
                    <th class="px-4 py-2 text-left text-gray-600">Paid</th>
                    <th class="px-4 py-2 text-left text-gray-600">Given</th>
                    <th class="px-4 py-2 text-left text-gray-600">Change</th>
                    <th class="px-4 py-2 text-left text-gray-600">Balance</th>
                    <th class="px-4 py-2 text-left text-gray-600">Status</th>
                    <th class="px-4 py-2 text-left text-gray-600">By</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($payment->logs as $log)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2 text-xs text-gray-500">{{ $log->created_at->format('M d, Y h:i A') }}</td>
                    <td class="px-4 py-2 text-green-700">₱{{ number_format($log->amount_paid, 2) }}</td>
                    <td class="px-4 py-2">₱{{ number_format($log->amount_given, 2) }}</td>
                    <td class="px-4 py-2 text-blue-700">₱{{ number_format($log->change_given, 2) }}</td>
                    <td class="px-4 py-2 text-red-600">₱{{ number_format($log->remaining_balance, 2) }}</td>
                    <td class="px-4 py-2"><span class="text-xs px-2 py-0.5 rounded-full bg-gray-100">{{ $log->payment_status }}</span></td>
                    <td class="px-4 py-2 text-gray-500">{{ $log->processor->name ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <a href="{{ route('payments.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-600 hover:underline">
        <i class="fas fa-arrow-left"></i> Back to Payments
    </a>
</div>

@push('scripts')
<script>
function paymentForm(remaining) {
    return {
        amountGiven: '',
        remaining: remaining,
        change: 0,
        calculate() {
            const given = parseFloat(this.amountGiven) || 0;
            this.change = Math.max(0, given - this.remaining);
        }
    }
}
</script>
@endpush
@endsection
