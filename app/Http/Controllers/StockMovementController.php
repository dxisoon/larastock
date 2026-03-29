<?php
namespace App\Http\Controllers;

use App\Models\StockMovement;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StockMovementController extends Controller
{
    public function index()
    {
        $movements = StockMovement::with(['product', 'user'])->latest()->paginate(15);
        return view('stock_movements.index', compact('movements'));
    }

    public function create()
    {
        $products = Product::where('is_active', true)->orderBy('name')->get();
        return view('stock_movements.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'type'       => 'required|in:inward,outward',
            'quantity'   => 'required|integer|min:1',
            'reason'     => 'nullable|string|max:255',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($request->type === 'outward' && $product->stock_quantity < $request->quantity) {
            return back()->withErrors(['quantity' => 'Not enough stock. Available: ' . $product->stock_quantity]);
        }

        StockMovement::create([
            'product_id' => $request->product_id,
            'user_id' => Auth::id(),
            'type'       => $request->type,
            'quantity'   => $request->quantity,
            'reason'     => $request->reason,
        ]);

        $product->increment('stock_quantity', $request->type === 'inward' ? $request->quantity : -$request->quantity);

        return redirect()->route('stock-movements.index')->with('success', 'Stock movement recorded.');
    }

    public function show(StockMovement $stockMovement) { abort(404); }
    public function edit(StockMovement $stockMovement) { abort(404); }
    public function update(Request $request, StockMovement $stockMovement) { abort(404); }
    public function destroy(StockMovement $stockMovement) { abort(404); }
}