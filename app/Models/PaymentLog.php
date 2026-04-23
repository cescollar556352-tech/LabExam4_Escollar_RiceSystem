<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentLog extends Model
{
    protected $fillable = [
        'payment_id', 'order_id', 'amount_paid', 'amount_given',
        'change_given', 'remaining_balance', 'payment_status',
        'remarks', 'processed_by'
    ];

    protected $casts = [
        'amount_paid'       => 'decimal:2',
        'amount_given'      => 'decimal:2',
        'change_given'      => 'decimal:2',
        'remaining_balance' => 'decimal:2',
    ];

    public function payment()   { return $this->belongsTo(Payment::class); }
    public function order()     { return $this->belongsTo(Order::class); }
    public function processor() { return $this->belongsTo(User::class, 'processed_by'); }
}
