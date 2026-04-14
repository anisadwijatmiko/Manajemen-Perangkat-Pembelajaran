<?php

namespace App\Helpers;

use App\Models\LogAktivitas;
use Illuminate\Support\Facades\Auth;

class LogAktivitasHelper
{
    public static function catat($aksi, $tipeTarget = null, $targetId = null, $targetNama = null, $keterangan = null)
    {
        $user = Auth::user();
        
        if (!$user) {
            return;
        }
        
        LogAktivitas::create([
            'user_id' => $user->id,
            'user_role' => $user->role ?? 'tidak diketahui',
            'user_nama' => $user->name ?? $user->email,
            'aksi' => $aksi,
            'tipe_target' => $tipeTarget,
            'target_id' => $targetId,
            'target_nama' => $targetNama,
            'keterangan' => $keterangan
        ]);
    }
}