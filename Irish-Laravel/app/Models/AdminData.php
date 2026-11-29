<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminData extends Model
{
    protected $table = 'admin_data';

    const CREATED_AT = null;
    const UPDATED_AT = 'updated_at';

    protected $fillable = [
        'nama_admin',
        'email_admin',
        'password_hash',
    ];

    protected $hidden = [
        'password_hash',
    ];
}
