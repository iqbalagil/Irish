<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransaksiData extends Model
{
    protected $table = 'transaksi_data';
    public $timestamps = false;

    protected $fillable = [
        'kode_transaksi',
        'akun_id',
        'product_id',
        'nama_produk',
        'nama_pembeli',
        'email_pembeli',
        'jumlah',
        'harga_satuan',
        'total',
        'metode_pembayaran',
        'status',
    ];

    public function akun(): BelongsTo
    {
        return $this->belongsTo(AkunData::class, 'akun_id');
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(ProductData::class, 'product_id');
    }
}
