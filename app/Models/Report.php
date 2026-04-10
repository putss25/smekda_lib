<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $guarded = [];

    // Relasi ke User (Siapa yang lapor)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Buku (Jika laporannya tentang buku rusak/hilang)
    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
