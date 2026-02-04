<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PinjamModel extends Model
{
    protected $table = "tb_pinjam";
    protected $primaryKey = "idpinjam";
    protected $fillable = ['idsiswa','idpetugas','waktupinjam'];

    public function petugas(){
        return $this->belongsTo(
            PetugasModel::class,
            'idpetugas',
            'idpetugas'
        );
    }

    public function siswa(){
        return $this->belongsTo(
            SiswaModel::class,
            'idsiswa',
            'idsiswa'
        );
    }

    public function pinjamdetail(){
        return $this->hasMany(
            PinjamDetailModel::class,
            'idpinjam',
            'idpinjam'
        );
    }
}
