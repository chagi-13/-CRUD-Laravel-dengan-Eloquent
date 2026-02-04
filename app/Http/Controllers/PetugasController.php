<?php

namespace App\Http\Controllers;

use App\Models\PetugasModel;
use Illuminate\Http\Request;

class PetugasController extends Controller
{
    public function petugas() {
        $petugas = PetugasModel::all();
        
        return view('petugas/petugas',['datapetugas'=>$petugas]);
    }

    public function tambah() {
        return view('petugas/tambah');
    }

    public function tambahaksi(Request $ambil) {
        PetugasModel::create([
            'nip' => $ambil -> nip,
            'namapetugas' => $ambil -> namapetugas,
            'hppetugas' => $ambil -> hppetugas
        ]);
        
        return redirect('petugas');
    }

    public function edit($id) {
        $petugas = PetugasModel::where('idpetugas',$id)->get();
        
        return view('petugas/edit',['datapetugas'=>$petugas]);
    } 

    public function editaksi(Request $ambil) {
        PetugasModel::where('idpetugas', $ambil->id)->update([
            'nip' => $ambil -> nip,
            'namapetugas' => $ambil -> namapetugas,
            'hppetugas' => $ambil -> hppetugas
        ]);

        return redirect('petugas');
    }

    public function hapus($id) {
        PetugasModel::where('idpetugas',$id)->delete();
        
        return redirect('petugas');
    }
}
