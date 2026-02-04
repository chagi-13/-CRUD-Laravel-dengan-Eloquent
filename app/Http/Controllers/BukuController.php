<?php

namespace App\Http\Controllers;

use App\Models\BukuModel;
use App\Models\PenerbitModel;
use App\Models\PenulisModel;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function buku() {
        $buku = BukuModel::with('penulis','penerbit')->get();
        
        return view('buku/buku',['databuku'=>$buku]);
    }

    public function tambah() {
        $penerbit = PenerbitModel::all();
        $penulis = PenulisModel::all();

        return view('buku/tambah',['datapenerbit'=>$penerbit,'datapenulis'=>$penulis]);
    }

    public function tambahaksi(Request $ambil) {
        BukuModel::create([
            'kodebuku' => $ambil -> kodebuku,
            'judul' => $ambil -> judul,
            'stok' => $ambil -> stok,
            'idpenerbit' => $ambil -> idpenerbit,
            'idpenulis' => $ambil -> idpenulis
        ]);

        return redirect('buku');
    }

    public function edit($id) {
        $buku = BukuModel::where('idbuku',$id)->get();
        $penerbit = PenerbitModel::all();
        $penulis = PenulisModel::all();
        
        return view('buku/edit',['databuku'=>$buku,'datapenerbit'=>$penerbit,'datapenulis'=>$penulis]);
    }  

    public function editaksi(Request $ambil) {
        BukuModel::where('idbuku', $ambil->id)->update([
            'kodebuku' => $ambil -> kodebuku,
            'judul' => $ambil -> judul,
            'stok' => $ambil -> stok,
            'idpenerbit' => $ambil -> idpenerbit,
            'idpenulis' => $ambil -> idpenulis
        ]);

        return redirect('buku');
    }

    public function hapus($id) {
        BukuModel::where('idbuku',$id)->delete();
        
        return redirect('buku');
    }
}
