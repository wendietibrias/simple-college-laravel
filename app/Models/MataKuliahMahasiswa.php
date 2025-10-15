<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataKuliahMahasiswa extends Model
{
    protected $table = 'mata_kuliah_mahasiswa';

    protected $fillable = [
        'mata_kuliah_id',
        'mahasiswa_id'
    ];

    public function mataKuliah(){
        return $this->belongsToMany(MataKuliah::class,'mata_kuliah_id');
    }

    public function mahasiswa(){
        return $this->belongsToMany(Mahasiswa::class,'mahasiswa_id');
    }
}
