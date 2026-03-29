@extends('layouts.app')
@section('title', 'Orders')
@section('content')
<div class="flex justify-between items-center mb-4">
    <p class="text-sm text-gray-500">{{ $orders->total() }} orders total</p>
    <a href="{{ route('orders.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-lg hover:bg-indigo-700">+ New Sale (POS)</a>
</div>
<div class="bg-white rounded-xl shadow-sm border overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
            <tr>
                <th class="px-5 py-3 text-left">Order #</th>
                <th class="px-5 py-3 text-left">Processed By</th>
                <th class="px-5 py-3 text-right">Total</th>
                <th class="px-5 py-3 text-center">Status</th>
                <th class="px-5 py-3 text-left">Date</th>
                <th class="px-5 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($orders as $order)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3 font-mono text-xs font-medium text-gray-800">{{ $order->order_number }}</td>
                <td class="px-5 py-3 text-gray-500">{{ $order->user->name ?? 'N/A' }}</td>
                <td class="px-5 py-3 text-right font-medium">RM {{ number_format($order->total_amount, 2) }}</td>
                <td class="px-5 py-3 text-center">
                    <span class="text-xs px-2 py-1 rounded-full {{ $order->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </td>
                <td class="px-5 py-3 text-gray-400">{{ $order->created_at->format('d M Y, h:i A') }}</td>
                <td class="px-5 py-3 text-right">
                    <a href="{{ route('orders.show', $order) }}" class="text-indigo-600 hover:underline">View</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-5 py-8 text-center text-gray-400">No orders yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $orders->links() }}</div>
@endsection