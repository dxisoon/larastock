<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'sku', 'name', 'description', 'category_id', 'supplier_id',
        'price', 'stock_quantity', 'low_stock_threshold', 'image', 'is_active'
    ];

    protected $casts = ['is_active' => 'boolean', 'price' => 'decimal:2'];

    // Relationships
    public function category()       { return $this->belongsTo(Category::class); }
    public function supplier()       { return $this->belongsTo(Supplier::class); }
    public function stockMovements() { return $this->hasMany(StockMovement::class); }
    public function orderItems()     { return $this->hasMany(OrderItem::class); }

    // Stock status helpers
    public function isOutOfStock(): bool  { return $this->stock_quantity <= 0; }
    public function isLowStock(): bool    { return $this->stock_quantity > 0 && $this->stock_quantity <= $this->low_stock_threshold; }
    public function isInStock(): bool     { return $this->stock_quantity > $this->low_stock_threshold; }

    // Auto-generate SKU
    public static function generateSku(): string {
        return 'SKU-' . strtoupper(uniqid());
    }
}