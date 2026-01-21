<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketType extends Model
{
    use HasFactory;

    protected $fillable = ['nama'];

    // Relasi ke Tiket
    public function tikets()
    {
        return $this->hasMany(\App\Models\Tiket::class);
    }
}
