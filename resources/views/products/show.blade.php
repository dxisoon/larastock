@extends('layouts.app')
@section('title', $product->name)
@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="md:col-span-2 space-y-4">
        <div class="bg-white rounded-xl shadow-sm border p-6">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">{{ $product->name }}</h2>
                    <p class="text-xs font-mono text-gray-400 mt-1">{{ $product->sku }}</p>
                </div>
                @if($product->isOutOfStock())
                    <span class="px-3 py-1 bg-red-100 text-red-700 text-sm rounded-full">Out of stock</span>
                @elseif($product->isLowStock())
                    <span class="px-3 py-1 bg-yellow-100 text-yellow-700 text-sm rounded-full">Low stock</span>
                @else
                    <span class="px-3 py-1 bg-green-100 text-green-700 text-sm rounded-full">In stock</span>
                @endif
            </div>
            @if($product->image)
                <img src="{{ Storage::url($product->image) }}" class="w-full max-h-48 object-cover rounded-lg mb-4">
            @endif
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div><p class="text-gray-400">Category</p><p class="font-medium">{{ $product->category->name ?? '—' }}</p></div>
                <div><p class="text-gray-400">Supplier</p><p class="font-medium">{{ $product->supplier->name ?? '—' }}</p></div>
                <div><p class="text-gray-400">Price</p><p class="font-medium text-indigo-600">RM {{ number_format($product->price, 2) }}</p></div>
                <div><p class="text-gray-400">Stock Quantity</p><p class="font-bold text-lg">{{ $product->stock_quantity }}</p></div>
                <div><p class="text-gray-400">Low Stock Threshold</p><p class="font-medium">{{ $product->low_stock_threshold }}</p></div>
            </div>
            @if($product->description)
                <p class="mt-4 text-sm text-gray-500">{{ $product->description }}</p>
            @endif
            <div class="mt-4 flex gap-3">
                <a href="{{ route('products.edit', $product) }}" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-lg hover:bg-indigo-700">Edit</a>
                <a href="{{ route('products.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-lg hover:bg-gray-200">Back</a>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border p-5">
        <h3 class="font-semibold text-gray-700 mb-3">Stock Movement History</h3>
        <div class="space-y-2 max-h-96 overflow-y-auto">
            @forelse($product->stockMovements->take(20) as $movement)
            <div class="flex items-center justify-between text-sm py-1 border-b">
                <div>
                    <span class="font-medium {{ $movement->type === 'inward' ? 'text-green-600' : 'text-red-500' }}">
                        {{ $movement->type === 'inward' ? '▲' : '▼' }} {{ $movement->quantity }}
                    </span>
                    <p class="text-xs text-gray-400">{{ $movement->reason ?? '—' }}</p>
                </div>
                <p class="text-xs text-gray-400">{{ $movement->created_at->format('d M y') }}</p>
            </div>
            @empty
            <p class="text-sm text-gray-400">No movements yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection