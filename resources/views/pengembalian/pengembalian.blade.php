@extends('master.master2')
@section('content')

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Form Pengembalian Buku</h1>

    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card bg-light text-black shadow">
                <div class="card-body">
                    Cari Mahasiswa
                    <input type="text" class="form-control" id="carimhs" placeholder="Ketik Nama Mahasiswa....">
                    <input type="hidden" name="_token" id="csrf" value="{{ Session::token() }}">
                    <div class="mt-3">
                        NIM
                        <input type="text" class="form-control" id="nim" placeholder="Nim" readonly>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Data Peminjaman -->
    <div class="card shadow mb-4" id="tabel_data" style="visibility: hidden;">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Buku yang Sedang Dipinjam</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Buku</th>
                            <th>Jumlah Pinjam</th>
                            <th>Tanggal Pinjam</th>
                            <th>Batas Kembali</th>
                            <th>Jml Kembali</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="isi_tabel">
                        <!-- Diisi oleh Javascript -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('page-script')
<script type="text/javascript">
    $(document).ready(function() {
        // Autocomplete Mahasiswa
        $("#carimhs").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: "{{ route('pengembalian.cari') }}",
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
                ambilDataPinjam(ui.item.nim);
                return false;
            }
        });

        // Ambil data buku yang dipinjam
        function ambilDataPinjam(nim) {
            $.ajax({
                url: "{{ route('pengembalian.data') }}",
                type: "POST",
                data: {
                    _token: $("#csrf").val(),
                    nim: nim
                },
                success: function(data) {
                    $('#tabel_data').css('visibility', 'visible');
                    $('#isi_tabel').empty();
                    let no = 1;

                    if (data.length === 0) {
                        $('#isi_tabel').append('<tr><td colspan="7" class="text-center">Tidak ada buku yang sedang dipinjam.</td></tr>');
                        return;
                    }

                    $.each(data, function(key, item) {
                        let row = '<tr>' +
                            '<td>' + no + '</td>' +
                            '<td>' + item.judul_buku + '</td>' +
                            '<td>' + item.jml_pinjam + ' Pcs</td>' +
                            '<td>' + item.tanggal_pinjam + '</td>' +
                            '<td>' + item.tanggal_kembali + '</td>' +
                            '<td><input type="number" class="form-control form-control-sm" id="kembali_' + item.detail_id + '" value="' + item.jml_pinjam + '" min="1" max="' + item.jml_pinjam + '" style="width: 80px;"></td>' +
                            '<td><button class="btn btn-success btn-sm kembalikan" data-id="' + item.detail_id + '">Kembalikan</button></td>' +
                            '</tr>';
                        $('#isi_tabel').append(row);
                        no++;
                    });
                }
            });
        }

        // Aksi Tombol Kembalikan
        $('body').on('click', '.kembalikan', function() {
            let detail_id = $(this).data('id');
            let nim = $('#nim').val();
            let jml_kembali = $('#kembali_' + detail_id).val();

            if (confirm("Apakah Anda yakin mengembalikan " + jml_kembali + " buku?")) {
                $.ajax({
                    url: "{{ route('pengembalian.proses') }}",
                    type: "POST",
                    data: {
                        _token: $("#csrf").val(),
                        detail_id: detail_id,
                        jml_kembali: jml_kembali
                    },
                    success: function(data) {
                        alert(data.success);
                        ambilDataPinjam(nim);
                    },
                    error: function(data) {
                        alert("Terjadi kesalahan!");
                    }
                });
            }
        });
    });
</script>
@endpush
@endsection