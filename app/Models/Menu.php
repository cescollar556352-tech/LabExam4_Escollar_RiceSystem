<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'type', 'price_per_kilo', 'stock_kg', 'description', 'is_available'];

    protected $casts = ['price_per_kilo' => 'decimal:2', 'stock_kg' => 'decimal:2', 'is_available' => 'boolean'];

    public function orders() { return $this->hasMany(Order::class); }

    public function scopeAvailable($query) { return $query->where('is_available', true); }
}
