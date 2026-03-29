@extends('layouts.app')
@section('title', 'New Sale — POS')
@section('content')
<div class="max-w-2xl bg-white rounded-xl shadow-sm border p-6">
    <form action="{{ route('orders.store') }}" method="POST" class="space-y-4" id="pos-form">
        @csrf

        <div id="items-container" class="space-y-3">
            <div class="item-row grid grid-cols-12 gap-2 items-end">
                <div class="col-span-7">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Product</label>
                    <select name="items[0][product_id]" required class="product-select w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        <option value="">— Select product —</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" data-price="{{ $product->price }}" data-stock="{{ $product->stock_quantity }}">
                                {{ $product->name }} — RM {{ number_format($product->price,2) }} ({{ $product->stock_quantity }} in stock)
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-span-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Qty</label>
                    <input type="number" name="items[0][quantity]" value="1" min="1" required
                        class="qty-input w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                </div>
                <div class="col-span-2">
                    <button type="button" onclick="removeRow(this)" class="w-full py-2 bg-red-100 text-red-600 text-sm rounded-lg hover:bg-red-200">✕</button>
                </div>
            </div>
        </div>

        <button type="button" onclick="addRow()" class="text-sm text-indigo-600 hover:underline">+ Add another item</button>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Notes (optional)</label>
            <input type="text" name="notes" placeholder="Walk-in customer, ref #, etc."
                class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
        </div>

        <div class="bg-gray-50 rounded-lg p-4 text-sm">
            <div class="flex justify-between font-semibold text-gray-800">
                <span>Estimated Total</span>
                <span id="total-display">RM 0.00</span>
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-lg hover:bg-indigo-700">Complete Sale</button>
            <a href="{{ route('orders.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-lg hover:bg-gray-200">Cancel</a>
        </div>
    </form>
</div>

<script>
let rowIndex = 1;
const products = {{ Illuminate\Support\Js::from($products->map(fn($p) => [
    'id' => $p->id, 
    'name' => $p->name, 
    'price' => $p->price, 
    'stock' => $p->stock_quantity
])) }};

function buildOptions(selectedId = '') {
    return products.map(p =>
        `<option value="${p.id}" data-price="${p.price}" data-stock="${p.stock}" ${p.id == selectedId ? 'selected' : ''}>
            ${p.name} — RM ${parseFloat(p.price).toFixed(2)} (${p.stock} in stock)
        </option>`
    ).join('');
}

function addRow() {
    const container = document.getElementById('items-container');
    const div = document.createElement('div');
    div.className = 'item-row grid grid-cols-12 gap-2 items-end';
    div.innerHTML = `
        <div class="col-span-7">
            <select name="items[${rowIndex}][product_id]" required class="product-select w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                <option value="">— Select product —</option>
                ${buildOptions()}
            </select>
        </div>
        <div class="col-span-3">
            <input type="number" name="items[${rowIndex}][quantity]" value="1" min="1" required
                class="qty-input w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
        </div>
        <div class="col-span-2">
            <button type="button" onclick="removeRow(this)" class="w-full py-2 bg-red-100 text-red-600 text-sm rounded-lg hover:bg-red-200">✕</button>
        </div>`;
    container.appendChild(div);
    rowIndex++;
    attachListeners();
}

function removeRow(btn) {
    const rows = document.querySelectorAll('.item-row');
    if (rows.length > 1) { btn.closest('.item-row').remove(); updateTotal(); }
}

function updateTotal() {
    let total = 0;
    document.querySelectorAll('.item-row').forEach(row => {
        const sel = row.querySelector('.product-select');
        const qty = row.querySelector('.qty-input');
        const opt = sel.options[sel.selectedIndex];
        if (opt && opt.dataset.price) total += parseFloat(opt.dataset.price) * parseInt(qty.value || 0);
    });
    document.getElementById('total-display').textContent = 'RM ' + total.toFixed(2);
}

function attachListeners() {
    document.querySelectorAll('.product-select, .qty-input').forEach(el => {
        el.oninput = updateTotal;
    });
}
attachListeners();
</script>
@endsection