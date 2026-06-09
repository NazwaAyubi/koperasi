<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Angsuran extends Model
{
    public function pinjaman()
{
    return $this->belongsTo(Pinjaman::class);
}
}
