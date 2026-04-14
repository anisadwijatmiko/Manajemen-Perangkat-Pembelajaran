<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Desa extends Model
{
    use HasFactory;

    protected $table = 'desa';
    protected $primaryKey = 'desaID';

    protected $fillable = ['kecamatanID', 'nama_desa'];

    public function kecamatan()
    {
        return $this->belongsTo(Kecamatan::class, 'kecamatanID');
    }

    public function karyawan()
    {
        return $this->hasMany(Karyawan::class, 'desaID');
    }
}
