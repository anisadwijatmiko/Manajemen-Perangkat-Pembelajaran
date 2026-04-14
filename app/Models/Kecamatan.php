<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kecamatan extends Model
{
    use HasFactory;

    protected $table = 'kecamatan';
    protected $primaryKey = 'kecamatanID';

    protected $fillable = ['kabupatenID', 'nama_kecamatan'];

    public function kabupaten()
    {
        return $this->belongsTo(Kabupaten::class, 'kabupatenID');
    }

    public function desa()
    {
        return $this->hasMany(Desa::class, 'kecamatanID');
    }

    public function karyawan()
    {
        return $this->hasMany(Karyawan::class, 'kecamatanID');
    }
}
