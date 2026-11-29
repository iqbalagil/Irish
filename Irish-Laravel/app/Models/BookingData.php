<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingData extends Model
{
    protected $table = 'booking_data';
    public $timestamps = false;

    protected $fillable = [
        'akun_id',
        'tempat_id',
        'nama_pemesan',
        'nomor_hp',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'keperluan',
        'total_biaya',
        'status',
    ];

    public function akun(): BelongsTo
    {
        return $this->belongsTo(AkunData::class, 'akun_id');
    }

    public function tempat(): BelongsTo
    {
        return $this->belongsTo(TempatBooking::class, 'tempat_id');
    }
}
