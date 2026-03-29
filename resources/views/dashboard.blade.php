@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl p-5 shadow-sm border">
        <p class="text-sm text-gray-500">Total Products</p>
        <p class="text-3xl font-bold text-gray-800 mt-1">{{ $totalProducts }}</p>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm border">
        <p class="text-sm text-gray-500">Low Stock</p>
        <p class="text-3xl font-bold text-yellow-500 mt-1">{{ $lowStockProducts }}</p>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm border">
        <p class="text-sm text-gray-500">Out of Stock</p>
        <p class="text-3xl font-bold text-red-500 mt-1">{{ $outOfStock }}</p>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm border">
        <p class="text-sm text-gray-500">Total Orders</p>
        <p class="text-3xl font-bold text-indigo-600 mt-1">{{ $totalOrders }}</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    {{-- Low stock alerts --}}
    <div class="bg-white rounded-xl shadow-sm border">
        <div class="px-5 py-4 border-b flex items-center justify-between">
            <h3 class="font-semibold text-gray-700">⚠️ Low Stock Alerts</h3>
            <a href="{{ route('products.index') }}" class="text-xs text-indigo-600 hover:underline">View all</a>
        </div>
        <div class="divide-y">
            @forelse($lowStockItems as $product)
            <div class="px-5 py-3 flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $product->name }}</p>
                    <p class="text-xs text-gray-400">{{ $product->sku }}</p>
                </div>
                @if($product->stock_quantity == 0)
                    <span class="text-xs px-2 py-1 bg-red-100 text-red-700 rounded-full font-medium">Out of stock</span>
                @else
                    <span class="text-xs px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full font-medium">{{ $product->stock_quantity }} left</span>
                @endif
            </div>
            @empty
            <p class="px-5 py-4 text-sm text-gray-400">All products are well stocked 🎉</p>
            @endforelse
        </div>
    </div>

    {{-- Recent stock movements --}}
    <div class="bg-white rounded-xl shadow-sm border">
        <div class="px-5 py-4 border-b flex items-center justify-between">
            <h3 class="font-semibold text-gray-700">🔄 Recent Movements</h3>
            <a href="{{ route('stock-movements.index') }}" class="text-xs text-indigo-600 hover:underline">View all</a>
        </div>
        <div class="divide-y">
            @forelse($recentMovements as $movement)
            <div class="px-5 py-3 flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $movement->product->name ?? 'N/A' }}</p>
                    <p class="text-xs text-gray-400">by {{ $movement->user->name ?? 'N/A' }} · {{ $movement->created_at->diffForHumans() }}</p>
                </div>
                <span class="text-xs px-2 py-1 rounded-full font-medium {{ $movement->type === 'inward' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                    {{ $movement->type === 'inward' ? '+' : '-' }}{{ $movement->quantity }}
                </span>
            </div>
            @empty
            <p class="px-5 py-4 text-sm text-gray-400">No stock movements yet.</p>
            @endforelse
        </div>
    </div>

</div>
@endsection