@extends('layouts.app')
@section('title', 'Rice Products')

@section('content')
<div class="flex items-center justify-between mb-6">
    <p class="text-gray-500">Manage all available rice products</p>
    <a href="{{ route('menus.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center gap-2">
        <i class="fas fa-plus"></i> Add Product
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-5 py-3 text-left text-gray-600">Product Name</th>
                <th class="px-5 py-3 text-left text-gray-600">Type</th>
                <th class="px-5 py-3 text-left text-gray-600">Price/Kilo</th>
                <th class="px-5 py-3 text-left text-gray-600">Stock (kg)</th>
                <th class="px-5 py-3 text-left text-gray-600">Status</th>
                <th class="px-5 py-3 text-left text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($menus as $menu)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3 font-medium text-gray-800">{{ $menu->name }}</td>
                <td class="px-5 py-3 text-gray-600">{{ $menu->type }}</td>
                <td class="px-5 py-3 font-semibold text-green-700">₱{{ number_format($menu->price_per_kilo, 2) }}</td>
                <td class="px-5 py-3">{{ number_format($menu->stock_kg, 2) }} kg</td>
                <td class="px-5 py-3">
                    <span class="px-2 py-1 rounded-full text-xs {{ $menu->is_available ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $menu->is_available ? 'Available' : 'Unavailable' }}
                    </span>
                </td>
                <td class="px-5 py-3 flex items-center gap-2">
                    <a href="{{ route('menus.edit', $menu) }}" class="text-blue-600 hover:underline text-xs"><i class="fas fa-edit"></i> Edit</a>
                    <form method="POST" action="{{ route('menus.destroy', $menu) }}" onsubmit="return confirm('Delete this product?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline text-xs"><i class="fas fa-trash"></i> Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-5 py-8 text-center text-gray-400">No rice products added yet.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-5 py-3 border-t">{{ $menus->links() }}</div>
</div>
@endsection
