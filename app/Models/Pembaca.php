<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembaca extends Model
{
    use HasFactory;

    protected $table = 'pembaca';
    protected $primaryKey = 'id_pembaca';

    protected $fillable = [
        'nama_depan',
        'nama_belakang',
        'email',
        'no_telepon',
        'alamat',
    ];

    public function getRouteKeyName()
    {
        return 'id_pembaca';
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'id_pembaca', 'id_pembaca');
    }
}
