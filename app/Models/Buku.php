<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'buku';
    protected $primaryKey = 'isbn';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'isbn',
        'judul',
        'edisi',
        'kategori',
        'harga',
        'id_penerbit',
    ];

    public function getRouteKeyName()
    {
        return 'isbn';
    }

    public function penerbit()
    {
        return $this->belongsTo(Penerbit::class, 'id_penerbit', 'id_penerbit');
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'isbn', 'isbn');
    }
}
