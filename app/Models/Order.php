<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number', 'customer_name', 'customer_contact',
        'menu_id', 'quantity_kg', 'price_per_kilo', 'total_cost',
        'status', 'notes', 'created_by'
    ];

    protected $casts = [
        'quantity_kg'    => 'decimal:2',
        'price_per_kilo' => 'decimal:2',
        'total_cost'     => 'decimal:2',
    ];

    public function menu()    { return $this->belongsTo(Menu::class); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
    public function payment() { return $this->hasOne(Payment::class); }
    public function paymentLogs() { return $this->hasMany(PaymentLog::class); }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($order) {
            $order->order_number = 'ORD-' . strtoupper(uniqid());
            $order->total_cost   = $order->quantity_kg * $order->price_per_kilo;
        });
    }
}
