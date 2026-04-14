<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kabupaten extends Model
{
    use HasFactory;

    protected $table = 'kabupaten';
    protected $primaryKey = 'kabupatenID';

    protected $fillable = ['provinsiID', 'nama_kabupaten'];

    public function provinsi()
    {
        return $this->belongsTo(Provinsi::class, 'provinsiID');
    }

    public function kecamatan()
    {
        return $this->hasMany(Kecamatan::class, 'kabupatenID');
    }

    public function karyawan()
    {
        return $this->hasMany(Karyawan::class, 'kabupatenID');
    }
}
