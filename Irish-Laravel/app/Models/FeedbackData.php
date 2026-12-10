<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeedbackData extends Model
{
    protected $table = 'feedback_data';
    public $timestamps = false;

    protected $fillable = [
        'akun_id',
        'tempat_id',
        'product_id',
        'nama_pengguna',
        'pesan',
        'rating',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    public function akun(): BelongsTo
    {
        return $this->belongsTo(AkunData::class, 'akun_id');
    }

    public function tempat(): BelongsTo
    {
        return $this->belongsTo(TempatBooking::class, 'tempat_id');
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(ProductData::class, 'product_id');
    }
}
