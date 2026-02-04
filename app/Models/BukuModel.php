<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BukuModel extends Model
{
    protected $table = "tb_buku";
    protected $primaryKey = "idbuku";
    protected $fillable = ['kodebuku','judul','stok','idpenerbit','idpenulis'];

    public function penerbit(){
        return $this->belongsTo(
            PenerbitModel::class,
            'idpenerbit',
            'idpenerbit'
        );
    }

    public function penulis(){
        return $this->belongsTo(
            PenulisModel::class,
            'idpenulis',
            'idpenulis'
        );
    }

    public function pinjamdetail(){
        return $this->hasMany(
            PinjamDetailModel::class,
            'idbuku',
            'idbuku'
        );
    }
}
