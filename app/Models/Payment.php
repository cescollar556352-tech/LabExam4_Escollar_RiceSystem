<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'amount_due', 'amount_paid', 'amount_given',
        'change_given', 'remaining_balance', 'payment_status',
        'payment_method', 'remarks', 'processed_by'
    ];

    protected $casts = [
        'amount_due'        => 'decimal:2',
        'amount_paid'       => 'decimal:2',
        'amount_given'      => 'decimal:2',
        'change_given'      => 'decimal:2',
        'remaining_balance' => 'decimal:2',
    ];

    public function order()     { return $this->belongsTo(Order::class); }
    public function processor() { return $this->belongsTo(User::class, 'processed_by'); }
    public function logs()      { return $this->hasMany(PaymentLog::class); }
}
