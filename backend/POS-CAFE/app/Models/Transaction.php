<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'user_id',
        'total_amount',
        'payment_method',
        'status',
        'midtrans_snap_token',
        'midtrans_transaction_id',
    ];

    /**
     * Relasi ke User (Kasir)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke TransactionDetail (Item yang dibeli)
     */
    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }
}