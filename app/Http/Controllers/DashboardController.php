<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\StockMovement;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts    = Product::where('is_active', true)->count();
        $lowStockProducts = Product::where('is_active', true)
            ->whereColumn('stock_quantity', '<=', 'low_stock_threshold')
            ->where('stock_quantity', '>', 0)
            ->count();
        $outOfStock       = Product::where('is_active', true)->where('stock_quantity', 0)->count();
        $totalOrders      = Order::count();
        $recentMovements  = StockMovement::with(['product', 'user'])
            ->latest()->take(8)->get();
        $lowStockItems    = Product::where('is_active', true)
            ->whereColumn('stock_quantity', '<=', 'low_stock_threshold')
            ->orderBy('stock_quantity')
            ->take(6)->get();

        return view('dashboard', compact(
            'totalProducts', 'lowStockProducts', 'outOfStock',
            'totalOrders', 'recentMovements', 'lowStockItems'
        ));
    }
}