@extends('master.master2')
@section('content')

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <button type="button" class="btn btn-primary" id="muncul_modal">
                    Tambah Buku
                </button>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Buku</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Kode Buku</th>
                            <th>Judul</th>
                            <th>Tahun</th>
                            <th>Jumlah</th>
                            <th>Pengarang ID</th>
                            <th>Penerbit ID</th>
                            <th>Rak ID</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($buku as $b)
                        <tr>
                            <td>{{ $b->kode_buku }}</td>
                            <td>{{ $b->judul_buku }}</td>
                            <td>{{ $b->tahun_terbit }}</td>
                            <td>{{ $b->jumlah }}</td>
                            <td>{{ $b->nama }}</td>
                            <td>{{ $b->penerbit_id }}</td>
                            <td>{{ $b->rak_kode_rak }}</td>
                            <td>
                                <!-- Tombol Edit & Hapus menggunakan kode_buku -->
                                <a onclick="javascript:void(0)" data-id="{{ $b->kode_buku }}"
                                    class="btn btn-success btn-sm editBuku">
                                    <span class="icon text-white-50"><i class="fas fa-check"></i></span>
                                    <span class="text">Edit</span></a>

                                <a onclick="javascript:void(0)" data-id="{{ $b->kode_buku }}"
                                    class="btn btn-warning btn-sm deleteBuku">
                                    <span class="icon text-white-50">
                                        <i class="fas fa-exclamation-triangle"></i>
                                    </span>
                                    <span class="text">Hapus</span>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Form -->
    <div class="modal fade" id="addBukuModal" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Tambah Buku</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <input type="hidden" name="ver" id="ver" value="0">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <input type="hidden" name="_token" id="csrf" value="{{ Session::token() }}">
                                <input type="text" class="form-control" id="kode_buku" placeholder="Kode Buku">
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control" id="judul_buku" placeholder="Judul Buku">
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control" id="tahun_terbit" placeholder="Tahun Terbit">
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control" id="jumlah" placeholder="Jumlah Buku">
                            </div>
                            <div class="form-group">
                                <select class="form-control" id="pengarang_id">
                                    <option value="">Pilih Pengarang</option>
                                    @foreach ($pengarang as $pgr)
                                    <option value="{{ $pgr->id }}">{{ $pgr->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control" id="penerbit_id" placeholder="ID Penerbit">
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control" id="rak_kode_rak" placeholder="Kode Rak">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary btn-block" id="simpan_bukus">Save</button>
                    <button type="button" class="btn btn-secondary btn-block" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    @push('page-script')
    <script type="text/javascript">
        $(document).ready(function() {
            // Tampilkan Modal Tambah
            $('#muncul_modal').click(function() {
                $('#addBukuModal').modal('show');
                $('#ver').val("0");
                $('#simpan_bukus').html('Save');
                $('.modal-title').html('Tambah Buku');

                // Bersihkan form & buka kunci readonly
                $('#kode_buku').val("").removeAttr('readonly');
                $('#judul_buku').val("");
                $('#tahun_terbit').val("");
                $('#jumlah').val("");
                $('#pengarang_id').val("");
                $('#penerbit_id').val("");
                $('#rak_kode_rak').val("");
            });

            // Proses Simpan (Tambah & Edit)
            $('#simpan_bukus').click(function() {
                let kode_buku = $('#kode_buku').val();
                let judul_buku = $('#judul_buku').val();
                let tahun_terbit = $('#tahun_terbit').val();
                let jumlah = $('#jumlah').val();
                let pengarang_id = $('#pengarang_id').val();
                let penerbit_id = $('#penerbit_id').val();
                let rak_kode_rak = $('#rak_kode_rak').val();
                let ver = $('#ver').val();

                /*// Validasi form kosong
                if (kode_buku == "" || judul == "" || tahun_terbit == "" || jumlah == "" || pengarang_id == "" || penerbit_id == "" || rak_kode_rak == "") {
                    alert('Lengkapi isian data !');
                    return;
                }*/

                let url = (ver == "0") ? "/buku/tambah" : "/buku/update";

                $.ajax({
                    url: url,
                    type: "POST",
                    data: {
                        _token: $("#csrf").val(),
                        kode_buku: kode_buku,
                        judul_buku: judul_buku,
                        tahun_terbit: tahun_terbit,
                        jumlah: jumlah,
                        pengarang_id: pengarang_id,
                        penerbit_id: penerbit_id,
                        rak_kode_rak: rak_kode_rak,
                    },
                    success: function(data) {
                        alert(ver == "0" ? 'Sukses Tambah Data' : 'Sukses Update Data');
                        window.location = "/buku";
                    },
                    error: function(response) {
                        if (response.responseJSON && response.responseJSON.error) {
                            let data = response.responseJSON.error;
                            $.each(data, function(key, value) {
                                alert(value);
                            });
                        } else {
                            alert('Terjadi kesalahan sistem');
                        }
                    }
                });
            });

            // Proses Edit (Menampilkan data ke modal)
            $('body').on('click', '.editBuku', function() {
                var id = $(this).data('id');
                $.ajax({
                    url: "/buku/edit/" + id,
                    type: "GET",
                    dataType: 'json',
                    success: function(data) {
                        $('#addBukuModal').modal('show');
                        $('#simpan_bukus').html('Edit');
                        $('#ver').val("1");
                        $('.modal-title').html('Edit Buku');

                        // Isi form dan kunci kode_buku
                        $('#kode_buku').val(data.data.kode_buku).attr('readonly', true);
                        $('#judul_buku').val(data.data.judul_buku);
                        $('#tahun_terbit').val(data.data.tahun_terbit);
                        $('#jumlah').val(data.data.jumlah);
                        $('#pengarang_id').val(data.data.pengarang_id);
                        $('#penerbit_id').val(data.data.penerbit_id);
                        $('#rak_kode_rak').val(data.data.rak_kode_rak);
                    }
                });
            });

            // Proses Delete
            $('body').on('click', '.deleteBuku', function() {
                var id = $(this).data('id');
                if (confirm("Apakah Anda yakin ingin menghapus buku ini?")) {
                    $.ajax({
                        type: "DELETE",
                        url: "/buku/delete/" + id,
                        data: {
                            _token: $("#csrf").val(),
                        },
                        success: function(data) {
                            window.location = "/buku";
                        },
                        error: function(data) {
                            console.log('Error:', data);
                        }
                    });
                }
            });
        });
    </script>
    @endpush

    @endsection