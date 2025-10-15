<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    protected $table = 'mata_kuliah';

    protected $fillable = [
        'nama_mk',
        'sks',
        'kode_mk',
        'dosen_id'
    ];

    public function dosen(){
        return $this->belongsTo(Dosen::class,'dosen_id');
    }

    public function mataKuliahMahasiswa(){
        return $this->hasMany(MataKuliahMahasiswa::class,'mata_kuliah_id');
    }
}
