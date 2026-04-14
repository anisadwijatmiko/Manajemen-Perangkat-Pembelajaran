<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favorit extends Model
{
    protected $table = 'favorit';
    protected $primaryKey = 'favoritID';
    public $timestamps = true;

    protected $fillable = [
        'userID',
        'perangkatID'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'userID');
    }

    public function perangkat()
    {
        return $this->belongsTo(PerangkatPembelajaran::class, 'perangkatID');
    }
}