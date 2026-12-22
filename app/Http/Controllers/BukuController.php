<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Exception;

class BukuController extends Controller
{
    public function index()
    {
        $jmlbuku = DB::table('bukus')->count();
        $jmlmhs = DB::table('mahasiswas')->count();

        return view('awal.index', [
            'jmlbuku' => $jmlbuku,
            'jmlmhs' => $jmlmhs
        ]);
    }

    // 1. Menampilkan Halaman Tabel Buku
    public function dataBuku()
    {
        // Proses JOIN (Buku dengan Pengarang)
        $buku = DB::table('bukus')
            ->join('pengarangs', 'bukus.pengarang_id', '=', 'pengarangs.id')
            ->select('bukus.*', 'pengarangs.nama as nama')
            ->get();

        // Ambil data pengarang untuk isi Dropdown di Modal
        $pengarang = DB::table('pengarangs')->get();

        return view('buku.buku', [
            'buku' => $buku,
            'pengarang' => $pengarang
        ]);
    }

    // 2. Proses Tambah Data
    public function store(Request $request)
    {
        // Kumpulan pesan error bahasa Indonesia
        $message = [
            'kode_buku.required'    => 'Kode Buku wajib diisi!',
            'kode_buku.unique'      => 'Kode Buku sudah ada, silakan gunakan yang lain!',

            'judul_buku.required'        => 'Judul Buku wajib diisi!',
            'tahun_terbit.required' => 'Tahun Terbit wajib diisi!',
            'tahun_terbit.integer'  => 'Tahun Terbit harus berupa angka!',
            'jumlah.required'       => 'Jumlah Buku wajib diisi!',
            'jumlah.integer'        => 'Jumlah Buku harus berupa angka!',
            'pengarang_id.required' => 'ID Pengarang wajib diisi!',
            'penerbit_id.required'  => 'ID Penerbit wajib diisi!',
            'rak_kode_rak.required' => 'Kode Rak wajib diisi!',
        ];

        // Aturan validasi
        $validator = Validator::make($request->all(), [
            'kode_buku'    => 'required|unique:bukus',
            'judul_buku'        => 'required',
            'tahun_terbit' => 'required|integer',
            'jumlah'       => 'required|integer',
            'pengarang_id' => 'required|integer',
            'penerbit_id'  => 'required|integer',
            'rak_kode_rak' => 'required|integer',
        ], $message); // Masukkan variabel $message ke sini

        if ($validator->passes()) {
            DB::table('bukus')->insert([
                'kode_buku'    => $request->kode_buku,
                'judul_buku'        => $request->judul_buku,
                'tahun_terbit' => $request->tahun_terbit,
                'jumlah'       => $request->jumlah,
                'pengarang_id' => $request->pengarang_id,
                'penerbit_id'  => $request->penerbit_id,
                'rak_kode_rak' => $request->rak_kode_rak,
            ]);
            return response()->json(['success' => 'Berhasil tambah data']);
        } else {
            // Mengembalikan error (422) agar ditangkap oleh AJAX di View
            return response()->json(['error' => $validator->errors()->all()], 422);
        }
    }

    // 3. Mengambil Data untuk Form Edit
    public function edit($id)
    {
        $buku = DB::table('bukus')->where('kode_buku', $id)->first();
        return response()->json(array('data' => $buku));
    }

    // 4. Proses Update Data
    public function update(Request $request)
    {
        try {
            $ubah = DB::table('bukus')->where('kode_buku', $request->kode_buku)->update([
                'judul_buku'        => $request->judul_buku,
                'tahun_terbit' => $request->tahun_terbit,
                'jumlah'       => $request->jumlah,
                'pengarang_id' => $request->pengarang_id,
                'penerbit_id'  => $request->penerbit_id,
                'rak_kode_rak' => $request->rak_kode_rak,
            ]);
            return response()->json(array('data' => $ubah), 200);
        } catch (Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // 5. Proses Hapus Data
    public function destroy($id)
    {
        $hapus = DB::table('bukus')->where('kode_buku', $id)->delete();
        return response()->json(array('data' => $hapus), 200);
    }
}
