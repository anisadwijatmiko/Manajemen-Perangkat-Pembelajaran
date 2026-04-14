<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relasi 1 User punya 1 Karyawan
     */ 
    public function karyawan()
    {
        return $this->hasOne(Karyawan::class, 'user_id', 'id');
    }

    /**
     * Relasi ke GuruMapel melalui Karyawan
     */
    public function guruMapel()
    {
        return $this->hasManyThrough(
            GuruMapel::class,
            Karyawan::class,
            'user_id', // Foreign key di tabel karyawan
            'karyawanID', // Foreign key di tabel guru_mapel
            'id', // Local key di tabel users
            'karyawanID' // Local key di tabel karyawan
        );
    }
}