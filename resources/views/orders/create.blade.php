@extends('layouts.app')
@section('title', 'Create Order')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-lg font-semibold text-gray-700 mb-4">New Order</h2>

        @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-300 text-red-700 rounded-lg p-3 text-sm">
                <ul class="list-disc list-inside">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <form method="POST" action="{{ route('orders.store') }}" class="space-y-4" x-data="orderForm()">
            @csrf

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Customer Name <span class="text-red-500">*</span></label>
                    <input type="text" name="customer_name" value="{{ old('customer_name') }}" required
                        class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-400 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Contact Number</label>
                    <input type="text" name="customer_contact" value="{{ old('customer_contact') }}"
                        class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-400 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Select Rice Product <span class="text-red-500">*</span></label>
                <select name="menu_id" required x-model="selectedMenuId" @change="updatePrice()" class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-400 focus:outline-none">
                    <option value="">-- Select Product --</option>
                    @foreach($menus as $menu)
                        <option value="{{ $menu->id }}" data-price="{{ $menu->price_per_kilo }}" {{ old('menu_id') == $menu->id ? 'selected' : '' }}>
                            {{ $menu->name }} ({{ $menu->type }}) - ₱{{ number_format($menu->price_per_kilo, 2) }}/kg
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Quantity (kg) <span class="text-red-500">*</span></label>
                    <input type="number" name="quantity_kg" step="0.1" min="0.1" value="{{ old('quantity_kg') }}" required
                        x-model="quantity" @input="calculate()"
                        class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-400 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Price per Kilo</label>
                    <input type="text" readonly x-bind:value="'₱' + pricePerKilo.toFixed(2)"
                        class="w-full border rounded-lg px-3 py-2 text-sm bg-gray-50 text-gray-600">
                </div>
            </div>

            {{-- Live Total Display --}}
            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="flex items-center justify-between">
                    <span class="text-gray-700 font-medium">Total Cost</span>
                    <span class="text-2xl font-bold text-green-700" x-text="'₱' + totalCost.toFixed(2)">₱0.00</span>
                </div>
                <p class="text-xs text-gray-500 mt-1" x-show="quantity > 0 && pricePerKilo > 0"
                    x-text="quantity + ' kg × ₱' + pricePerKilo.toFixed(2) + '/kg = ₱' + totalCost.toFixed(2)"></p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                <textarea name="notes" rows="2"
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-400 focus:outline-none">{{ old('notes') }}</textarea>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg text-sm">
                    <i class="fas fa-plus-circle mr-1"></i> Place Order
                </button>
                <a href="{{ route('orders.index') }}" class="px-5 py-2 border rounded-lg text-sm text-gray-600 hover:bg-gray-50">Cancel</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function orderForm() {
    return {
        selectedMenuId: '{{ old('menu_id') }}',
        pricePerKilo: 0,
        quantity: {{ old('quantity_kg', 0) }},
        totalCost: 0,
        updatePrice() {
            const sel = document.querySelector(`option[value="${this.selectedMenuId}"]`);
            this.pricePerKilo = sel ? parseFloat(sel.dataset.price) : 0;
            this.calculate();
        },
        calculate() {
            this.totalCost = (parseFloat(this.quantity) || 0) * this.pricePerKilo;
        }
    }
}
</script>
@endpush
@endsection
