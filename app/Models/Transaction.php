<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
// TAMBAHKAN BARIS INI:
use App\Models\SaleDetail; 

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'invoice_number', 
        'total_price', 
        'discount', 
        'final_price', 
        'paid_amount', 
        'change_amount'
    ];

    public function user(): BelongsTo 
    {
        return $this->belongsTo(User::class);
    }

    public function details(): HasMany
    {
        // Ganti 'transaction_id' jadi 'sale_id'
        return $this->hasMany(SaleDetail::class, 'sale_id');
    }
}