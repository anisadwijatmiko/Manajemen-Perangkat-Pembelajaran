<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisPerangkat extends Model
{
    protected $table = 'jenis_perangkat';   
    protected $primaryKey = 'jenisID'; 

    protected $fillable = [
        'nama_jenis',
    ];

    // Tambahkan relasi ini
    public function perangkatPembelajaran()
    {
        return $this->hasMany(PerangkatPembelajaran::class, 'jenisID', 'jenisID');
    }
    
    // Optional: untuk menghitung jumlah dengan kondisi tertentu
    public function perangkatPembelajaranByUser($karyawanID = null)
    {
        $query = $this->hasMany(PerangkatPembelajaran::class, 'jenisID', 'jenisID');
        
        if ($karyawanID) {
            $query->whereHas('guruMapel', function($q) use ($karyawanID) {
                $q->where('karyawanID', $karyawanID);
            });
        }
        
        return $query;
    }
}
