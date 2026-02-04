<?php

namespace App\Http\Controllers;

use App\Models\PenulisModel;
use Illuminate\Http\Request;

class PenulisController extends Controller
{
    public function penulis() {
        $penulis = PenulisModel::all();
        
        return view('penulis/penulis',['datapenulis'=>$penulis]);
    }

    public function tambah() {
        return view('penulis/tambah');
    }

    public function tambahaksi(Request $ambil) {
        PenulisModel::create([
            'namapenulis' => $ambil -> namapenulis
        ]);
        
        return redirect('penulis');
    }

    public function edit($id) {
        $penulis = PenulisModel::where('idpenulis',$id)->get();
        
        return view('penulis/edit',['datapenulis'=>$penulis]);
    } 

    public function editaksi(Request $ambil) {
        PenulisModel::where('idpenulis', $ambil->id)->update([
            'namapenulis' => $ambil -> namapenulis
        ]);

        return redirect('penulis');
    }

    public function hapus($id) {
        PenulisModel::where('idpenulis',$id)->delete();
        
        return redirect('penulis');
    }
}
