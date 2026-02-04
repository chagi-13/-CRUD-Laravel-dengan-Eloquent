<?php

namespace App\Http\Controllers;

use App\Models\SiswaModel;
use DB;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function siswa() {
        $siswa = SiswaModel::all();
        
        return view('siswa/siswa',['datasiswa'=>$siswa]);
    }

    public function tambah() {
        return view('siswa/tambah');
    }

    public function tambahaksi(Request $ambil) {
        SiswaModel::create([
            'nis' => $ambil -> nis,
            'nama' => $ambil -> nama,
            'kelas' => $ambil -> kelas,
            'alamat' => $ambil -> alamat,
            'hp' => $ambil -> hp
        ]);

        return redirect('siswa');
    }

    public function edit($id) {
        $siswa = SiswaModel::where('idsiswa',$id)->get();
        
        return view('siswa/edit',['datasiswa'=>$siswa]);
    }  

    public function editaksi(Request $ambil) {
        SiswaModel::where('idsiswa', $ambil->id)->update([
            'nis' => $ambil -> nis,
            'nama' => $ambil -> nama,
            'kelas' => $ambil -> kelas,
            'alamat' => $ambil -> alamat,
            'hp' => $ambil -> hp
        ]);

        return redirect('siswa');
    }

    public function hapus($id) {
        SiswaModel::where('idsiswa',$id)->delete();
        
        return redirect('siswa');
    }
}
