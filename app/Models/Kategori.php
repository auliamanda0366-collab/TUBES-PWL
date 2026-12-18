<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori';
    protected $primaryKey = 'kd_kategori';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['kd_kategori', 'nama_kategori'];
}