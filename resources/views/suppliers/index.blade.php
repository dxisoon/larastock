@extends('layouts.app')
@section('title', 'Suppliers')
@section('content')
<div class="flex justify-between items-center mb-4">
    <p class="text-sm text-gray-500">{{ $suppliers->total() }} suppliers total</p>
    <a href="{{ route('suppliers.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-lg hover:bg-indigo-700">+ New Supplier</a>
</div>
<div class="bg-white rounded-xl shadow-sm border overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
            <tr>
                <th class="px-5 py-3 text-left">Name</th>
                <th class="px-5 py-3 text-left">Contact</th>
                <th class="px-5 py-3 text-left">Email</th>
                <th class="px-5 py-3 text-left">Phone</th>
                <th class="px-5 py-3 text-center">Products</th>
                <th class="px-5 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($suppliers as $supplier)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3 font-medium text-gray-800">{{ $supplier->name }}</td>
                <td class="px-5 py-3 text-gray-500">{{ $supplier->contact_person ?? '—' }}</td>
                <td class="px-5 py-3 text-gray-500">{{ $supplier->email ?? '—' }}</td>
                <td class="px-5 py-3 text-gray-500">{{ $supplier->phone ?? '—' }}</td>
                <td class="px-5 py-3 text-center">{{ $supplier->products_count }}</td>
                <td class="px-5 py-3 text-right space-x-2">
                    <a href="{{ route('suppliers.edit', $supplier) }}" class="text-indigo-600 hover:underline">Edit</a>
                    @if(Auth::user()->isAdmin())
                    <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" class="inline" onsubmit="return confirm('Delete this supplier?')">
                        @csrf @method('DELETE')
                        <button class="text-red-500 hover:underline">Delete</button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-5 py-8 text-center text-gray-400">No suppliers yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $suppliers->links() }}</div>
@endsection