@extends('layouts.app')
@section('title', 'Products')
@section('content')
<div class="flex justify-between items-center mb-4">
    <form method="GET" class="flex gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or SKU..."
            class="border rounded-lg px-3 py-2 text-sm w-56 focus:outline-none focus:ring-2 focus:ring-indigo-400">
        <select name="category_id" class="border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
        <button class="px-4 py-2 bg-gray-700 text-white text-sm rounded-lg hover:bg-gray-800">Filter</button>
        @if(request()->hasAny(['search','category_id']))
            <a href="{{ route('products.index') }}" class="px-4 py-2 bg-gray-100 text-gray-600 text-sm rounded-lg hover:bg-gray-200">Clear</a>
        @endif
    </form>
    <a href="{{ route('products.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-lg hover:bg-indigo-700">+ New Product</a>
</div>

<div class="bg-white rounded-xl shadow-sm border overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
            <tr>
                <th class="px-5 py-3 text-left">Product</th>
                <th class="px-5 py-3 text-left">SKU</th>
                <th class="px-5 py-3 text-left">Category</th>
                <th class="px-5 py-3 text-right">Price</th>
                <th class="px-5 py-3 text-center">Stock</th>
                <th class="px-5 py-3 text-center">Status</th>
                <th class="px-5 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($products as $product)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3 font-medium text-gray-800">{{ $product->name }}</td>
                <td class="px-5 py-3 text-gray-400 font-mono text-xs">{{ $product->sku }}</td>
                <td class="px-5 py-3 text-gray-500">{{ $product->category->name ?? '—' }}</td>
                <td class="px-5 py-3 text-right">RM {{ number_format($product->price, 2) }}</td>
                <td class="px-5 py-3 text-center font-medium">{{ $product->stock_quantity }}</td>
                <td class="px-5 py-3 text-center">
                    @if($product->isOutOfStock())
                        <span class="text-xs px-2 py-1 bg-red-100 text-red-700 rounded-full">Out of stock</span>
                    @elseif($product->isLowStock())
                        <span class="text-xs px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full">Low stock</span>
                    @else
                        <span class="text-xs px-2 py-1 bg-green-100 text-green-700 rounded-full">In stock</span>
                    @endif
                </td>
                <td class="px-5 py-3 text-right space-x-2">
                    <a href="{{ route('products.show', $product) }}" class="text-gray-500 hover:underline">View</a>
                    <a href="{{ route('products.edit', $product) }}" class="text-indigo-600 hover:underline">Edit</a>
                    @if(Auth::user()->isAdmin())
                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Archive this product?')">
                        @csrf @method('DELETE')
                        <button class="text-red-500 hover:underline">Archive</button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="px-5 py-8 text-center text-gray-400">No products found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection