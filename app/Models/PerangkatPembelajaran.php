<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerangkatPembelajaran extends Model
{
    protected $table = 'perangkat_pembelajaran';
    protected $primaryKey = 'perangkatID';
    public $timestamps = true;

    protected $fillable = [
        'guru_mapelID',
        'jenisID',
        'tahun_ajaran',
        'semester',
        'nama_dokumen',
        'file_path',
        'keterangan',
        'kode_arsip',
        'status',
        'catatan_revisi'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relasi ke guru_mapel
    public function guruMapel()
    {
        return $this->belongsTo(GuruMapel::class, 'guru_mapelID', 'guru_mapelID');
    }

    // Relasi ke jenis_perangkat
    public function jenisPerangkat()
    {
        return $this->belongsTo(JenisPerangkat::class, 'jenisID', 'jenisID');
    }

    // Get file icon
    public function getFileIconAttribute()
    {
        $extension = pathinfo($this->file_path, PATHINFO_EXTENSION);
        
        $icons = [
            'pdf' => 'fa-file-pdf text-red-500',
            'doc' => 'fa-file-word text-blue-500',
            'docx' => 'fa-file-word text-blue-500',
            'xls' => 'fa-file-excel text-green-500',
            'xlsx' => 'fa-file-excel text-green-500',
            'ppt' => 'fa-file-powerpoint text-orange-500',
            'pptx' => 'fa-file-powerpoint text-orange-500',
        ];
        
        return $icons[strtolower($extension)] ?? 'fa-file text-gray-500';
    }

    // Get status label dengan badge
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'menunggu' => '🟡 Menunggu',
            'perbaikan' => '🟠 Perbaikan',
            'disetujui' => '🟢 Disetujui',
            default => '⚪ Tidak diketahui'
        };
    }

    // Get status warna untuk badge
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'menunggu' => 'bg-yellow-100 text-yellow-800',
            'perbaikan' => 'bg-orange-100 text-orange-800',
            'disetujui' => 'bg-green-100 text-green-800',
            default => 'bg-gray-100 text-gray-800'
        };
    }
}