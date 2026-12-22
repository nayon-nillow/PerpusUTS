@extends('master.master2')
@section('content')

<form action="/mhs/tambah/proses">
    <div class="form-group">
        <label>NIM</label>
        <input type="text" name="nim"
            class="form-control form-control-user"
            placeholder="Masukkan NIM" required>
    </div>

    <div class="form-group">
        <label>Nama Mahasiswa</label>
        <input type="text" name="nama_mhs"
            class="form-control form-control-user"
            placeholder="Masukkan Nama Mahasiswa" required>
    </div>

    <div class="form-group">
        <label>Tempat Lahir</label>
        <input type="text" name="tempat_lahir"
            class="form-control form-control-user"
            placeholder="Masukkan Tempat Lahir" required>
    </div>

    <div class="form-group">
        <label>Tanggal Lahir</label>
        <input type="date" name="tgl_lahir"
            class="form-control" required>
    </div>

    <div class="form-group">
        <label>Program Studi</label>
        <select name="prodi_id" id="prodi_id" class="form-control" required>
            <!-- Pilihan default kosong -->
            <option value="">Pilih Program Studi</option>

            @foreach ($prodi as $p)
            <option value="{{ $p->kode_prodi }}">{{ $p->singkatan }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Tahun Masuk</label>
        <input type="number" name="th_masuk"
            class="form-control form-control-user"
            placeholder="Masukkan Tahun Masuk" required>
    </div>

    <button type="submit" class="btn btn-primary btn-user">
        Simpan
    </button>

    <a href="/mhs/show" class="btn btn-secondary btn-user">
        Kembali
    </a>

</form>
@endsection