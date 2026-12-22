<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index()
    {
        return view('pinjam.pinjam');
    }

    // 1. Autocomplete Mahasiswa (Disesuaikan dengan nama_mhs)
    public function aksiAutoComplete(Request $request)
    {
        $search = $request->search;
        if ($search == "") {
            $cari = DB::table('mahasiswas')->orderBy('nama_mhs', 'asc')->select('nama_mhs', 'nim')->limit(5)->get();
        } else {
            $cari = DB::table('mahasiswas')->orderBy('nama_mhs', 'asc')->select('nama_mhs', 'nim')->where('nama_mhs', 'like', '%' . $search . '%')->limit(5)->get();
        }

        $response = array();
        foreach ($cari as $mhs) {
            // Mengirim data dengan key 'nama' agar dibaca JS
            $response[] = array("nim" => $mhs->nim, "nama" => $mhs->nama_mhs);
        }
        return response()->json($response);
    }

    // 2. Autocomplete Buku (Disesuaikan dengan judul_buku)
    public function getDataBuku(Request $request)
    {
        $search = $request->search;
        if ($search == "") {
            $buku = DB::table('bukus')->orderBy('judul_buku', 'asc')->select('kode_buku', 'judul_buku', 'jumlah')->limit(5)->get();
        } else {
            $buku = DB::table('bukus')->orderBy('judul_buku', 'asc')->select('kode_buku', 'judul_buku', 'jumlah')->where('judul_buku', 'like', '%' . $search . '%')->limit(5)->get();
        }

        $response = array();
        foreach ($buku as $buku) {
            $response[] = array("value" => $buku->kode_buku, "label" => $buku->judul_buku, "jumlah" => $buku->jumlah);
        }
        return response()->json($response);
    }

    // 3. Proses Simpan (Validasi & Simpan ke 2 Tabel)
    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required',
            'kode_buku' => 'required|array'
        ], [
            'nim.required' => 'Pilih mahasiswa terlebih dahulu!',
            'kode_buku.required' => 'Tambahkan minimal satu buku ke tabel!'
        ]);

        // Simpan ke tabel induk (pinjams)
        $pinjam_id = DB::table('pinjams')->insertGetId([
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'nim' => $request->nim,
            'pegawai_id' => $request->pegawai_id,
        ]);

        // Simpan ke tabel detail_pinjams & Kurangi Stok
        if ($request->has('kode_buku')) {
            foreach ($request->kode_buku as $index => $kode) {
                $jml_pinjam = $request->jml_pinjam[$index];

                DB::table('detail_pinjams')->insert([
                    'pinjam_id' => $pinjam_id,
                    'kode_buku' => $kode,
                    'jml_pinjam' => $jml_pinjam,
                    'status' => $request->status[$index],
                ]);

                // Opsional: Kurangi stok buku otomatis
                DB::table('bukus')
                    ->where('kode_buku', $kode)
                    ->decrement('jumlah', $jml_pinjam);
            }
        }

        return redirect('/peminjaman')->with('success', 'Peminjaman berhasil disimpan!');
    }

    // Laporan Peminjaman (JOIN 4 Tabel)
    public function dataPeminjaman()
    {
        $data = DB::table('detail_pinjams')
            ->join('pinjams', 'detail_pinjams.pinjam_id', '=', 'pinjams.id')
            ->join('mahasiswas', 'pinjams.nim', '=', 'mahasiswas.nim')
            ->join('bukus', 'detail_pinjams.kode_buku', '=', 'bukus.kode_buku')
            ->where('detail_pinjams.jml_pinjam', '>', 0)
            ->select(
                'mahasiswas.nim',
                'mahasiswas.nama_mhs as nama',
                'bukus.judul_buku',
                'detail_pinjams.jml_pinjam',
                'pinjams.tanggal_pinjam',
                'pinjams.tanggal_kembali',
                'detail_pinjams.status',
                'detail_pinjams.updated_at' // <-- Ambil tanggal aktual kembali
            )
            ->orderBy('detail_pinjams.id', 'asc')
            ->get();

        // LOGIKA HITUNG TERLAMBAT (Tanpa Koma)
        foreach ($data as $d) {
            $d->telat_hari = 0;
            // Jika statusnya terlambat, hitung selisihnya
            if ($d->status == 'terlambat') {
                $tgl_batas = new \DateTime($d->tanggal_kembali);
                $tgl_aktual = new \DateTime($d->updated_at);

                // Menghitung selisih hari (mutlak / tanpa minus)
                $selisih = $tgl_aktual->diff($tgl_batas);
                $d->telat_hari = $selisih->days;
            }
        }

        return view('pinjam.data_peminjaman', ['data' => $data]);
    }
}
