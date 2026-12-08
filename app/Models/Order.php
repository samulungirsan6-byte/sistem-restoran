<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'order_code',
        'user_id',
        'table_id',
        'total_price',
        'status',
        'payment_proof',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function table()
    {
        return $this->belongsTo(Table::class);
    }

    public function menus()
    {
        return $this->belongsToMany(Menu::class, 'order_items')
                    ->withPivot(['quantity', 'price', 'subtotal', 'notes'])
                    ->withTimestamps();
    }
}