<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    use HasFactory;

    protected $primaryKey = 'karyawanID';
    protected $table = 'karyawan';

    protected $fillable = [
        'nip',
        'nama_karyawan',
        'jenis_kelamin',
        'jabatanID',
        'user_id',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'provinsiID',
        'kabupatenID',
        'kecamatanID',
        'desaID',
        'kode_pos'
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class, 'jabatanID');
    }

    public function provinsi()
    {
        return $this->belongsTo(Provinsi::class, 'provinsiID');
    }

    public function kabupaten()
    {
        return $this->belongsTo(Kabupaten::class, 'kabupatenID');
    }

    public function kecamatan()
    {
        return $this->belongsTo(Kecamatan::class, 'kecamatanID');
    }

    public function desa()
    {
        return $this->belongsTo(Desa::class, 'desaID');
    }

    public function perangkatPembelajaran()
    {
        return $this->hasMany(PerangkatPembelajaran::class, 'karyawanID', 'karyawanID');
    }

    /**
     * Relasi ke GuruMapel (mapel yang diajar)
     */
    public function guruMapel()
    {
        return $this->hasMany(GuruMapel::class, 'karyawanID', 'karyawanID');
    }

    /**
     * Get mapel yang diajar oleh guru ini (aktif)
     */
    public function getMapelAjarAttribute()
    {
        return $this->guruMapel()
            ->with('mataPelajaran')
            ->where('status', 'aktif')
            ->get()
            ->pluck('mataPelajaran');
    }

    /**
     * Get mapel IDs yang diajar
     */
    public function getMapelAjarIdsAttribute()
    {
        return $this->guruMapel()
            ->where('status', 'aktif')
            ->pluck('mapelID')
            ->toArray();
    }

    /**
     * Get kelas yang diajar oleh guru ini
     */
    public function getKelasAjarAttribute()
    {
        return $this->guruMapel()
            ->where('status', 'aktif')
            ->pluck('kelas')
            ->unique()
            ->values()
            ->toArray();
    }
}