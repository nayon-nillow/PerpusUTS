@extends('master.master2')
@section('content')

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Form Peminjaman Buku</h1>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form class="user" action="{{ route('peminjam.tambah') }}" method="POST">
        @csrf

        <!-- BARIS 1: HANYA UNTUK PENCARIAN MAHASISWA -->
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="card bg-light text-black shadow">
                    <div class="card-body">
                        Cari Mahasiswa
                        <input type="text" class="form-control" id="carimhs" name="carimhs" placeholder="Cari Mahasiswa....">
                        <input type="hidden" name="_token" id="csrf" value="{{ Session::token() }}">
                        <div class="mt-3">
                            NIM
                            <input type="text" class="form-control" id="nim" name="nim" placeholder="Nim" readonly required>
                        </div>
                    </div>
                </div>
            </div>
        </div> <!-- ROW DITUTUP DI SINI -->

        <!-- BARIS 2: FORM BUKU & TABEL (TURUN KE BAWAH) -->
        <div class="card shadow mb-4" id="buku_form" style="visibility: hidden;">
            <div class="card-header py-3">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            Cari Buku
                            <input type="text" class="form-control" id="caribuku" name="caribuku" placeholder="Cari buku">
                        </div>
                        <div class="form-group">
                            Kode Buku
                            <input type="text" class="form-control" id="kode_buku" placeholder="Kode Buku" readonly>
                        </div>
                        <div class="form-group">
                            Tanggal Pinjam
                            <input type="date" class="form-control" id="tanggal_pinjam" name="tanggal_pinjam" value="{{ date('Y-m-d') }}" readonly>
                        </div>
                        <div class="form-group">
                            Pegawai
                            <input type="text" class="form-control" id="pegawai_id" name="pegawai_id" value="1">
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-group">
                            Jumlah Peminjaman
                            <input type="text" class="form-control" id="jumlah_pinjam" name="jumlah_pinjam" placeholder="Jumlah dipinjam">
                        </div>
                        <div class="form-group">
                            Stok
                            <input type="text" class="form-control" id="jumlah" placeholder="Stok Buku" readonly>
                        </div>
                        <div class="form-group">
                            Tanggal Kembali
                            <input type="date" class="form-control" id="tanggal_kembali" name="tanggal_kembali" value="{{ date('Y-m-d', strtotime('+6 day', time())) }}">
                        </div>

                        <button type="button" class="btn btn-warning mt-2" id="tambah_tabel">Tambah Buku ke Tabel</button>
                    </div>
                </div>

                <hr>

                <div class="table-responsive">
                    <table id="tabelPinjam" class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Buku</th>
                                <th>Kode Buku</th>
                                <th>Stok Buku</th>
                                <th>Jumlah dipinjam</th>
                                <th>Sisa</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="template">
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-info">Pinjam</button>
                </div>
            </div>
        </div>
    </form>
</div>

@push('page-script')
<script type="text/javascript">
    $(document).ready(function() {
        let form_buku = document.getElementById('buku_form');
        form_buku.style.visibility = 'hidden';

        // Autocomplete Mahasiswa
        $("#carimhs").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: "{{ route('peminjam.cari') }}",
                    type: 'post',
                    dataType: "json",
                    data: {
                        _token: $("#csrf").val(),
                        search: request.term
                    },
                    success: function(data) {
                        response($.map(data, function(item) {
                            return {
                                label: item.nama,
                                value: item.nama,
                                nim: item.nim
                            };
                        }));
                    }
                });
            },
            select: function(event, ui) {
                $('#carimhs').val(ui.item.label);
                $('#nim').val(ui.item.nim);
                form_buku.style.visibility = 'visible';
                return false;
            }
        });

        // Autocomplete Buku
        $("#caribuku").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: "{{ route('peminjam.buku') }}",
                    type: 'post',
                    dataType: "json",
                    data: {
                        _token: $("#csrf").val(),
                        search: request.term
                    },
                    success: function(data) {
                        response($.map(data, function(item) {
                            return {
                                label: item.label,
                                value: item.value,
                                jumlah: item.jumlah
                            };
                        }));
                    }
                });
            },
            select: function(event, ui) {
                $('#caribuku').val(ui.item.label);
                $('#kode_buku').val(ui.item.value);
                $('#jumlah').val(ui.item.jumlah);
                return false;
            }
        });

        // Tambah ke Tabel
        var row = 1;
        $("#tambah_tabel").click(function() {
            let buku = $("#caribuku").val();
            let kode_buku = $("#kode_buku").val();
            let stok = $("#jumlah").val();
            let jml_pinjam = $("#jumlah_pinjam").val();
            let sisa = stok - jml_pinjam;

            if (kode_buku == "" || jml_pinjam == "") {
                alert("Pilih buku dan isi jumlah pinjam!");
                return;
            }

            let newRowHtml = '<tr>' +
                '<td><input type="text" class="form-control" name="nomor[]" value="' + row + '" readonly></td>' +
                '<td><input type="text" class="form-control" name="nama_buku[]" value="' + buku + '" readonly></td>' +
                '<td><input type="text" class="form-control" name="kode_buku[]" value="' + kode_buku + '" readonly></td>' +
                '<td><input type="text" class="form-control" name="stok_buku[]" value="' + stok + '" readonly></td>' +
                '<td><input type="text" class="form-control" name="jml_pinjam[]" value="' + jml_pinjam + '" readonly></td>' +
                '<td><input type="text" class="form-control" name="sisa[]" value="' + sisa + '" readonly></td>' +
                '<td><input type="text" class="form-control" name="status[]" value="dipinjam" readonly></td>' +
                '<td><button type="button" class="btn btn-danger btn-sm hapus-baris">Hapus</button></td>' +
                '</tr>';

            $("#template").append(newRowHtml);
            row++;

            // Reset form input
            document.getElementById("kode_buku").value = "";
            document.getElementById("caribuku").value = "";
            document.getElementById("jumlah_pinjam").value = "";
            document.getElementById("jumlah").value = "";
        });

        // Aksi Ketika Tombol Hapus Diklik
        $('body').on('click', '.hapus-baris', function() {
            $(this).closest('tr').remove();
        });

    });
</script>
@endpush
@endsection