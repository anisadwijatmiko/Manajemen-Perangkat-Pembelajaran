<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogAktivitas extends Model
{
    protected $table = 'log_aktivitas';
    protected $primaryKey = 'logID';
    public $timestamps = true;

    protected $fillable = [
        'user_id',
        'user_role',
        'user_nama',
        'aksi',
        'tipe_target',
        'target_id',
        'target_nama',
        'keterangan'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}