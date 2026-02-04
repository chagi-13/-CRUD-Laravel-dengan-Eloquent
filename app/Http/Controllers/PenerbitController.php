<?php

namespace App\Http\Controllers;

use App\Models\PenerbitModel;
use Illuminate\Http\Request;

class PenerbitController extends Controller
{
    public function penerbit(){
        $penerbit = PenerbitModel::all();

        return view('penerbit/penerbit',['datapenerbit'=> $penerbit]);
    }

    public function tambah(){
        return view('penerbit/tambah');
    }

    public function tambahaksi(Request $ambil){
        PenerbitModel::create([
            'namapenerbit'=>$ambil->namapenerbit,
            'kota'=>$ambil->kota,
            'isbn'=>$ambil->isbn
        ]);

        return redirect('penerbit');
    }

    public function edit($id){
        $penerbit = PenerbitModel::where('idpenerbit', $id)->get();

        return view('penerbit/edit', ['datapenerbit'=> $penerbit]);
    }

    public function editaksi(Request $ambil){
        PenerbitModel::where('idpenerbit',$ambil->id)->update([
            'namapenerbit'=>$ambil->namapenerbit,
            'kota'=>$ambil->kota,
            'isbn'=>$ambil->isbn
        ]);

        return redirect('penerbit');
    }

    public function hapus($id){
        PenerbitModel::where('idpenerbit',$id)->delete();

        return redirect('penerbit');
    }
}
