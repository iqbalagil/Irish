<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AkunData extends Model
{
    protected $table = 'akun_data';
    public $timestamps = false;

    protected $fillable = [
        'username',
        'email',
        'password_hash',
    ];

    protected $hidden = [
        'password_hash',
    ];

    public function produk(): HasMany
    {
        return $this->hasMany(ProductData::class, 'akun_id');
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(TransaksiData::class, 'akun_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(BookingData::class, 'akun_id');
    }

    public function feedbacks(): HasMany
    {
        return $this->hasMany(FeedbackData::class, 'akun_id');
    }
}
