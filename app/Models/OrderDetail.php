<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    use HasFactory;

    protected $fillable = ['order_id', 'product_id', 'quantity', 'price'];

    // Relación: Pertenece a una orden
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Relación: Pertenece a un producto (para saber el nombre del plato)
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
