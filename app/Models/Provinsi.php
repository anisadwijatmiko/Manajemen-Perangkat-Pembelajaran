<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Provinsi extends Model
{
    use HasFactory;

    protected $table = 'provinsi';
    protected $primaryKey = 'provinsiID';

    protected $fillable = ['nama_provinsi'];

    // Relasi ke kabupaten
    public function kabupaten()
    {
        return $this->hasMany(Kabupaten::class, 'provinsiID');
    }

    // Relasi ke karyawan
    public function karyawan()
    {
        return $this->hasMany(Karyawan::class, 'provinsiID');
    }
}
