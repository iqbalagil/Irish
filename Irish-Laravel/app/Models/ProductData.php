<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductData extends Model
{
    protected $table = 'product_data';
    public $timestamps = false;

    protected $fillable = [
        'akun_id',
        'nama_produk',
        'kategori',
        'deskripsi',
        'harga',
        'stok',
        'foto',
        'status_pengajuan',
    ];

    public function akun(): BelongsTo
    {
        return $this->belongsTo(AkunData::class, 'akun_id');
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(TransaksiData::class, 'product_id');
    }

    public function feedbacks(): HasMany
    {
        return $this->hasMany(FeedbackData::class, 'product_id');
    }
}
