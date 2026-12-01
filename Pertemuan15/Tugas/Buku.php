<?php

namespace Pertemuan15\Tugas;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'bukus';

    protected $fillable = [
        'kode_buku',
        'judul_buku',
        'penulis',
        'stok',
    ];
}