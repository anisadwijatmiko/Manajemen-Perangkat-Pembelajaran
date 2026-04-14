<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GuruMapel extends Model
{
    use HasFactory;

    protected $table = 'guru_mapel';
    protected $primaryKey = 'guru_mapelID';
    public $timestamps = true;

    protected $fillable = [
        'karyawanID',
        'mapelID',
        'tahun_ajaran',
        'kelas',
        'status'
    ];

    /**
     * Relasi ke Karyawan (guru)
     */
    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'karyawanID', 'karyawanID');
    }

    /**
     * Relasi ke Mata Pelajaran
     */
    public function mataPelajaran()
    {
        return $this->belongsTo(Mapel::class, 'mapelID', 'mapelID');
    }

    /**
     * RELASI KE PERANGKAT PEMBELAJARAN - TAMBAHKAN INI!
     */
    public function perangkat()
    {
        return $this->hasMany(PerangkatPembelajaran::class, 'guru_mapelID', 'guru_mapelID');
    }

    /**
     * Scope untuk filter aktif
     */
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }
}