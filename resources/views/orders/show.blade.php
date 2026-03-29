@extends('layouts.app')
@section('title', 'Order ' . $order->order_number)
@section('content')
<div class="max-w-2xl space-y-4">
    <div class="bg-white rounded-xl shadow-sm border p-6">
        <div class="flex items-start justify-between mb-4">
            <div>
                <h2 class="text-lg font-bold text-gray-800 font-mono">{{ $order->order_number }}</h2>
                <p class="text-sm text-gray-400 mt-1">{{ $order->created_at->format('d M Y, h:i A') }} · by {{ $order->user->name }}</p>
            </div>
            <span class="px-3 py-1 text-sm rounded-full {{ $order->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                {{ ucfirst($order->status) }}
            </span>
        </div>

        <table class="w-full text-sm mb-4">
            <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                <tr>
                    <th class="px-4 py-2 text-left">Product</th>
                    <th class="px-4 py-2 text-center">Qty</th>
                    <th class="px-4 py-2 text-right">Unit Price</th>
                    <th class="px-4 py-2 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($order->orderItems as $item)
                <tr>
                    <td class="px-4 py-2">{{ $item->product->name ?? 'N/A' }}</td>
                    <td class="px-4 py-2 text-center">{{ $item->quantity }}</td>
                    <td class="px-4 py-2 text-right">RM {{ number_format($item->unit_price, 2) }}</td>
                    <td class="px-4 py-2 text-right font-medium">RM {{ number_format($item->subtotal, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="border-t-2">
                    <td colspan="3" class="px-4 py-2 text-right font-bold">Total</td>
                    <td class="px-4 py-2 text-right font-bold text-indigo-600">RM {{ number_format($order->total_amount, 2) }}</td>
                </tr>
            </tfoot>
        </table>

        @if($order->notes)
            <p class="text-sm text-gray-500 border-t pt-3">Notes: {{ $order->notes }}</p>
        @endif

        <div class="mt-4">
            <a href="{{ route('orders.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-lg hover:bg-gray-200">← Back to Orders</a>
        </div>
    </div>
</div>
@endsection