<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number', 'user_id', 'total_amount', 'status', 'notes'
    ];

    protected $casts = ['total_amount' => 'decimal:2'];

    public function user()       { return $this->belongsTo(User::class); }
    public function orderItems() { return $this->hasMany(OrderItem::class); }

    // Auto-generate order number
    public static function generateOrderNumber(): string {
        return 'ORD-' . strtoupper(uniqid());
    }
}