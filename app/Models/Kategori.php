<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kategori extends Model
{
    use HasFactory;

    // Daftar kolom yang boleh diisi mass assignment
    protected $fillable = ['nama'];

    // Relasi ke model Buku
    public function bukus()
    {
        return $this->hasMany(Buku::class);
    }
}
