<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PinjamDetailModel extends Model 
{
    protected $table = "tb_pinjamdetail";
    protected $primaryKey = "idpinjamdetail";
    protected $fillable = ['idpinjam','idbuku'];

    public function pinjam(){
        return $this->belongsTo(
            PinjamModel::class,
            'idpinjam',
            'idpinjam'
        );
    }

    public function buku(){
        return $this->belongsTo(
            BukuModel::class,
            'idbuku',
            'idbuku'
        );
    }
}
