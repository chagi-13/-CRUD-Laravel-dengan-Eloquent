<?php

namespace App\Http\Controllers;

use App\Models\BukuModel;
use App\Models\PetugasModel;
use App\Models\PinjamDetailModel;
use App\Models\PinjamModel;
use App\Models\SiswaModel;
use DB;
use Illuminate\Http\Request;

class PinjamController extends Controller
{
    public function pinjam() {
        $pinjam = PinjamModel::with('siswa','petugas','pinjamdetail.buku')->get();
        
        return view('pinjam/pinjam',['datapinjam'=>$pinjam]);
    }

    public function tambah() {
        $siswa = SiswaModel::all();
        $petugas = PetugasModel::all();
        $buku = BukuModel::all();

        return view('pinjam/tambah',['datasiswa'=>$siswa,'datapetugas'=>$petugas, 'databuku'=>$buku]);
    }

    public function tambahaksi(Request $ambil) {
        DB::beginTransaction();

        try{
            $pinjam = PinjamModel::create([
                'idsiswa' => $ambil -> idsiswa,
                'idpetugas' => $ambil -> idpetugas,
                'waktupinjam' => $ambil -> waktupinjam
            ]);
            
            foreach ($ambil->buku as $b){
                PinjamDetailModel::create([
                    'idpinjam' => $pinjam -> idpinjam,
                    'idbuku' => $b
                ]);
            }

            DB::commit();
            return redirect('pinjam');
        } catch (\Exception $ex){
            DB::rollBack();
            return back()->with('error', $ex->getMessage());
        }
    }

    public function edit($id) {
        $detail = PinjamDetailModel::with([
            'pinjam.siswa',
            'pinjam.petugas',
            'buku'
        ])->where('idpinjamdetail', $id)->first();
        $siswa = SiswaModel::all();
        $petugas = PetugasModel::all();
        $buku = BukuModel::all();
        
        return view('pinjam/edit',['datadetail'=>$detail,'datasiswa'=>$siswa,'datapetugas'=>$petugas, 'databuku'=>$buku]);
    }  

    public function editaksi(Request $ambil) {
        DB::beginTransaction();

        try {
            PinjamModel::where('idpinjam', $ambil->idpinjam)->update([
                'idsiswa' => $ambil -> idsiswa,
                'idpetugas' => $ambil -> idpetugas
            ]);

            PinjamDetailModel::where('idpinjamdetail', $ambil->idpinjamdetail)
            ->update([
                'idbuku' => $ambil->idbuku
            ]);

            DB::commit();

            return redirect('pinjam');
        } catch (\Exception $ex){
            DB::rollBack();
            return back()->with('error', $ex->getMessage());
        }
    }

    public function hapus($id) {
        PinjamDetailModel::where('idpinjamdetail',$id)->delete();
        
        return redirect('pinjam');
    }
}
