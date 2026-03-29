@extends('layouts.app')
@section('title', 'Adjust Stock')
@section('content')
<div class="max-w-lg bg-white rounded-xl shadow-sm border p-6">
    <form action="{{ route('stock-movements.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Product</label>
            <select name="product_id" required class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                <option value="">— Select product —</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                        {{ $product->name }} (Stock: {{ $product->stock_quantity }})
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Movement Type</label>
            <select name="type" required class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                <option value="inward" {{ old('type') === 'inward' ? 'selected' : '' }}>Inward (Restock / Received)</option>
                <option value="outward" {{ old('type') === 'outward' ? 'selected' : '' }}>Outward (Damaged / Adjustment)</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
            <input type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" required
                class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Reason</label>
            <input type="text" name="reason" value="{{ old('reason') }}" placeholder="e.g. Monthly restock, damaged goods..."
                class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
        </div>
        <div class="flex gap-3">
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-lg hover:bg-indigo-700">Record Movement</button>
            <a href="{{ route('stock-movements.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-lg hover:bg-gray-200">Cancel</a>
        </div>
    </form>
</div>
@endsection