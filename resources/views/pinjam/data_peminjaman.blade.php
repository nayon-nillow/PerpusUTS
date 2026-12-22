@extends('master.master2')
@section('content')

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Laporan Peminjaman Buku</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Info Daftar Peminjaman</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Judul Buku</th>
                            <th>Jumlah</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $d)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $d->nim }}</td>
                            <td>{{ $d->nama }}</td>
                            <td>{{ $d->judul_buku }}</td>
                            <td>{{ $d->jml_pinjam }} Pcs</td>
                            <td>{{ $d->tanggal_pinjam }}</td>
                            <td>{{ $d->tanggal_kembali }}</td>
                            <td>
                                @if($d->status == 'dipinjam' || $d->status == 1)
                                Dipinjam

                                @elseif($d->status == 'tepat waktu')
                                <span class="text-success font-weight-bold">Dikembalikan Tepat Waktu</span>

                                @elseif($d->status == 'terlambat')
                                <span class="text-danger font-weight-bold">Dikembalikan Terlambat {{ $d->telat_hari }} Hari</span>

                                @else
                                {{ $d->status }}
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">Belum ada data peminjaman.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection