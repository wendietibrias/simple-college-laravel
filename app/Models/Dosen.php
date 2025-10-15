<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    protected $table = 'dosen';

    protected $fillable = [
        'nama',
        'email',
        'nip'
    ];

    public function mataKuliahs(){
        return $this->hasMany(MataKuliah::class,'dosen_id');
    }
}
