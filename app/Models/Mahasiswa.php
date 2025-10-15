<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswas';

    protected $fillable = [
        'nama',
        'email',
        'nim',
        'angkatan',
        'jurusan',
        'tempat_lahir',
        'maksimal_sks',
        'tanggal_lahir'
    ];

    public function mataKuliah(){
        return $this->hasMany(MataKuliahMahasiswa::class,'mahasiswa_id');
    }
}
