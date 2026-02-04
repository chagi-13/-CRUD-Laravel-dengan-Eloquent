<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiswaModel extends Model
{
    protected $table = "tb_siswa";
    protected $primaryKey = "idsiswa";
    protected $fillable = ['nis','nama','kelas','alamat','hp'];

    public function pinjam(){
        return $this->hasMany(
            PinjamModel::class,
            'idsiswa',
            'idsiswa'
        );
    }
}
