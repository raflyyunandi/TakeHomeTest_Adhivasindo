<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';
    protected $primaryKey = 'id_peminjaman';

    protected $fillable = [
        'id_pembaca',
        'isbn',
        'tanggal_pinjam',
        'tanggal_kembali',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date:Y-m-d',
        'tanggal_kembali' => 'date:Y-m-d',
    ];

    public function getRouteKeyName()
    {
        return 'id_peminjaman';
    }

    public function pembaca()
    {
        return $this->belongsTo(Pembaca::class, 'id_pembaca', 'id_pembaca');
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'isbn', 'isbn');
    }
}
