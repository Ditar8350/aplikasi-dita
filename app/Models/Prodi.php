<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Prodi extends Model
{
    use HasFactory;

    // nama tabel
    protected $table = 'prodi';

    // field yang boleh diisi (mass assignment)
    protected $fillable = [
        'nama_prodi',
        'singkatan'
    ];

    // relasi ke mahasiswa (1 prodi punya banyak mahasiswa)
    public function mahasiswa()
    {
        return $this->hasMany(Mahasiswa::class);
    }
}