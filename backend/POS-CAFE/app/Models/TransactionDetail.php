<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionDetail extends Model
{
    use HasFactory;

    // Tidak perlu timestamps (created_at, updated_at) untuk detail
    public $timestamps = false;

    protected $fillable = [
        'transaction_id',
        'menu_id',
        'quantity',
        'price',
    ];

    /**
     * Relasi ke Menu
     */
    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}