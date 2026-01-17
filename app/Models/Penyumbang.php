<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Penyumbang extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_penyumbang',
        'kontak',
        'alamat',
    ];
}