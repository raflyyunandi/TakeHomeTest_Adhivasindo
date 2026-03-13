<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penerbit extends Model
{
    use HasFactory;

    protected $table = 'penerbit';
    protected $primaryKey = 'id_penerbit';

    protected $fillable = [
        'nama',
        'tahun_terbit',
    ];

    public function getRouteKeyName()
    {
        return 'id_penerbit';
    }

    public function buku()
    {
        return $this->hasMany(Buku::class, 'id_penerbit', 'id_penerbit');
    }
}
