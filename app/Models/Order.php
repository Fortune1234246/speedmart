<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'table_id', 'total', 'status', 'payment_type'];

    // Relación: Pertenece a un mesero (User)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación: Pertenece a una mesa
    public function table()
    {
        return $this->belongsTo(Table::class);
    }

    // Relación: Tiene muchos detalles (platos pedidos)
    public function details()
    {
        return $this->hasMany(OrderDetail::class);
    }
}