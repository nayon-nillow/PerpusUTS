<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    //
    public function create()
    {
        $arrMhs = DB::table('mahasiswas')
            ->join('prodis', 'mahasiswas.prodi_id', '=', 'prodis.kode_prodi')
            ->get();
        return view('mahasiswa.tambah', ['mahasiswa' => $arrMhs]);
    }
    public function store(Request $request)
    {
        //---insert data ke table mahasiswa
        DB::table('mahasiswas')->insert([
            'nim' => $request->nim,
            'nama_mhs' => $request->nama_mhs,
            'tempat_lahir' => $request->tempat_lahir,
            'tgl_lahir' => $request->tgl_lahir,
            'prodi_id' => $request->prodi_id,
            'th_masuk' => $request->th_masuk
        ]);

        return redirect('/mhs/show'); // kembali ke view utama
    }

    public function munculFormTambah()
    {
        // 1. Ambil data prodi untuk isi dropdown
        $prodi = DB::table('prodis')->get();

        // 2. Kirim data prodi ke view form_tambah
        return view('mahasiswa.form_tambah', ['prodi' => $prodi]);
    }

    public function edit($id)
    {
        $prodi = DB::table('prodis')->get();
        $mahasiswa = DB::table('mahasiswas')
            ->join('prodis', 'mahasiswas.prodi_id', '=', 'prodis.kode_prodi')
            ->where('mahasiswas.nim', $id)
            ->select('mahasiswas.*', 'prodis.singkatan')
            ->first();

        $s = (object) [
            'prodi_id' => $mahasiswa->prodi_id,
            'singkatan' => $mahasiswa->singkatan
        ];

        return view('mahasiswa.edit_form', [
            'mahasiswa' => $mahasiswa,
            'prodi' => $prodi,
            's' => $s
        ]);
    }

    public function update(Request $request, $id)
    {
        DB::table('mahasiswas')->where('nim', $id)->update([
            'nama_mhs' => $request->nama_mhs,
            'tempat_lahir' => $request->tempat_lahir,
            'tgl_lahir' => $request->tgl_lahir,
            'prodi_id' => $request->prodi_id,
            'th_masuk' => $request->th_masuk
        ]);

        return redirect('/mhs/show'); // kembali ke view utama
    }

    public function delete($id)
    {
        DB::table('mahasiswas')->where('nim', $id)->delete();

        return redirect('/mhs/show');
    }
}
