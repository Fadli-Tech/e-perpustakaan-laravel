<?php

namespace Pertemuan19\Latihan;

use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    protected $table = 'anggotas';

    protected $fillable = ['kode_anggota', 'nama', 'email', 'status'];
}