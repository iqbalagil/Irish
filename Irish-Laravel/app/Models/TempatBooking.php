<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TempatBooking extends Model
{
    protected $table = 'tempat_booking';
    public $timestamps = false;

    protected $fillable = [
        'nama_tempat',
        'deskripsi',
        'waktu_booking',
        'harga_sewa',
        'gambar',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(BookingData::class, 'tempat_id');
    }

    public function feedbacks(): HasMany
    {
        return $this->hasMany(FeedbackData::class, 'tempat_id');
    }
}
