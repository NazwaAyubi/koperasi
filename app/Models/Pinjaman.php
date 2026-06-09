<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pinjaman extends Model
{
    public function anggota()
{
    return $this->belongsTo(Anggota::class);
}

public function angsurans()
{
    return $this->hasMany(Angsuran::class);
}
}
