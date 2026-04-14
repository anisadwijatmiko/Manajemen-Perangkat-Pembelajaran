<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mapel extends Model
{
    protected $table = 'mata_pelajaran';   
    protected $primaryKey = 'mapelID'; 

    protected $fillable = [
        'nama_mapel',
    ];
}
