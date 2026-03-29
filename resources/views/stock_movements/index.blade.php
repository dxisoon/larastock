@extends('layouts.app')
@section('title', 'Stock Movements')
@section('content')
<div class="flex justify-between items-center mb-4">
    <p class="text-sm text-gray-500">Full stock movement log</p>
    <a href="{{ route('stock-movements.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-lg hover:bg-indigo-700">+ Adjust Stock</a>
</div>
<div class="bg-white rounded-xl shadow-sm border overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
            <tr>
                <th class="px-5 py-3 text-left">Product</th>
                <th class="px-5 py-3 text-center">Type</th>
                <th class="px-5 py-3 text-center">Quantity</th>
                <th class="px-5 py-3 text-left">Reason</th>
                <th class="px-5 py-3 text-left">By</th>
                <th class="px-5 py-3 text-left">Date</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($movements as $movement)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3 font-medium text-gray-800">{{ $movement->product->name ?? 'N/A' }}</td>
                <td class="px-5 py-3 text-center">
                    @if($movement->type === 'inward')
                        <span class="text-xs px-2 py-1 bg-green-100 text-green-700 rounded-full">Inward</span>
                    @else
                        <span class="text-xs px-2 py-1 bg-red-100 text-red-700 rounded-full">Outward</span>
                    @endif
                </td>
                <td class="px-5 py-3 text-center font-bold {{ $movement->type === 'inward' ? 'text-green-600' : 'text-red-500' }}">
                    {{ $movement->type === 'inward' ? '+' : '-' }}{{ $movement->quantity }}
                </td>
                <td class="px-5 py-3 text-gray-500">{{ $movement->reason ?? '—' }}</td>
                <td class="px-5 py-3 text-gray-500">{{ $movement->user->name ?? 'N/A' }}</td>
                <td class="px-5 py-3 text-gray-400">{{ $movement->created_at->format('d M Y, h:i A') }}</td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-5 py-8 text-center text-gray-400">No movements recorded yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $movements->links() }}</div>
@endsection