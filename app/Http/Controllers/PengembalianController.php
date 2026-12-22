<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengembalianController extends Controller
{
    // 1. Tampilkan Halaman Form Pengembalian
    public function index()
    {
        return view('pengembalian.pengembalian');
    }

    // 2. Autocomplete Mahasiswa
    public function cariMahasiswa(Request $request)
    {
        $search = $request->search;
        if ($search == "") {
            $cari = DB::table('mahasiswas')->orderBy('nama_mhs', 'asc')->select('nama_mhs', 'nim')->limit(5)->get();
        } else {
            $cari = DB::table('mahasiswas')->orderBy('nama_mhs', 'asc')->select('nama_mhs', 'nim')->where('nama_mhs', 'like', '%' . $search . '%')->limit(5)->get();
        }

        $response = array();
        foreach ($cari as $mhs) {
            $response[] = array("nim" => $mhs->nim, "nama" => $mhs->nama_mhs);
        }
        return response()->json($response);
    }

    // 3. Ambil Data Buku yang MASIH DIPINJAM oleh Mahasiswa
    public function getDataPinjam(Request $request)
    {
        $nim = $request->nim;

        $data = DB::table('pinjams')
            ->join('detail_pinjams', 'pinjams.id', '=', 'detail_pinjams.pinjam_id')
            ->join('bukus', 'detail_pinjams.kode_buku', '=', 'bukus.kode_buku')
            ->where('pinjams.nim', $nim)
            ->where('detail_pinjams.status', 'dipinjam') // Hanya ambil yang statusnya 'dipinjam'
            ->select(
                'detail_pinjams.id as detail_id',
                'bukus.judul_buku',
                'bukus.kode_buku',
                'detail_pinjams.jml_pinjam',
                'pinjams.tanggal_pinjam',
                'pinjams.tanggal_kembali'
            )
            ->get();

        return response()->json($data);
    }

    // 4. Proses Kembalikan Buku (Cek Tepat Waktu / Terlambat)
    public function prosesKembali(Request $request)
    {
        $detail_id = $request->detail_id;
        $jml_kembali = (int) $request->jml_kembali;

        $detail = DB::table('detail_pinjams')
            ->join('pinjams', 'detail_pinjams.pinjam_id', '=', 'pinjams.id')
            ->where('detail_pinjams.id', $detail_id)
            ->select('detail_pinjams.*', 'pinjams.tanggal_kembali')
            ->first();

        if ($detail) {
            $hari_ini = date('Y-m-d');
            $batas_kembali = $detail->tanggal_kembali;
            $status_baru = ($hari_ini > $batas_kembali) ? 'terlambat' : 'tepat waktu';

            // JIKA PENGEMBALIAN TERAKHIR (LUNAS)
            if ($jml_kembali == $detail->jml_pinjam) {
                DB::table('detail_pinjams')->where('id', $detail_id)->update([
                    'status' => $status_baru,
                    'updated_at' => now(),
                ]);
            }
            // JIKA PENGEMBALIAN SEBAGIAN
            else {
                DB::table('detail_pinjams')->insert([
                    'pinjam_id' => $detail->pinjam_id,
                    'kode_buku' => $detail->kode_buku,
                    'jml_pinjam' => $jml_kembali,
                    'status' => $status_baru,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('detail_pinjams')->where('id', $detail_id)->update([
                    'jml_pinjam' => $detail->jml_pinjam - $jml_kembali,
                    'updated_at' => now(),
                ]);
            }

            DB::table('bukus')->where('kode_buku', $detail->kode_buku)->increment('jumlah', $jml_kembali);

            return response()->json(['success' => 'Berhasil memproses pengembalian ' . $jml_kembali . ' buku!']);
        }

        return response()->json(['error' => 'Data tidak ditemukan'], 404);
    }
}
