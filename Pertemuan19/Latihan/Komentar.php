<?php

namespace Pertemuan19\Latihan;

use Illuminate\Database\Eloquent\Model;

class Komentar extends Model
{
    protected $table = 'komentars';

    protected $fillable = ['pengirim', 'isi_komentar'];
}