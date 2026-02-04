<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenerbitModel extends Model
{
    protected $table = "tb_penerbit";
    protected $primaryKey = "idpenerbit";
    protected $fillable = ['namapenerbit','kota','isbn'];

    public function buku(){
        return $this->hasMany(
            BukuModel::class,
            'idpenerbit',
            'idpenerbit'
        );
    }
}
