<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenulisModel extends Model
{
    protected $table = "tb_penulis";
    protected $primaryKey = "idpenulis";
    protected $fillable = ['namapenulis'];

    public function buku(){
        return $this->hasMany(
            BukuModel::class,
            'idpenulis',
            'idpenulis'
        );
    }
}
