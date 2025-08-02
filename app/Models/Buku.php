<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
    use HasFactory;

    protected $fillable = [
        'judul',
        'penulis',
        'tahun',
        'kategori_id',
        'gambar',
        'file',
    ];
}
