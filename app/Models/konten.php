<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class konten extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'jenis_akun',
        'judul',
        'platform',
        'tanggal_upload',
        'status',
        'caption',
        'catatan'
    ];
}
