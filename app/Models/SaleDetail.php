<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleDetail extends Model
{
    // Sesuaikan fillable dengan kolom asli di database lo
    // Kalau di tabel sale_details kolomnya 'transaction_id', ganti 'sale_id' jadi 'transaction_id'
    protected $fillable = [
        'transaction_id', // Pastikan ini sinkron sama database!
        'product_id',
        'qty',
        'subtotal'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Tambahin relasi balik biar makin aman
    public function transaction()
{
    // Ganti 'transaction_id' jadi 'sale_id'
    return $this->belongsTo(Transaction::class, 'sale_id');
}
}