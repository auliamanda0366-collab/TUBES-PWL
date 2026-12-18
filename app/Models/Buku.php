<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku';
    protected $primaryKey = 'kd_buku';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kd_buku',
        'judul_buku',
        'penulis',
        'tahun_terbit',
        'kd_kategori',
        'cover',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kd_kategori', 'kd_kategori');
    }
}