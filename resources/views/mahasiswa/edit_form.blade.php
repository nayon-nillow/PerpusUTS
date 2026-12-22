@extends('master.master2')
@section('content')

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Edit Data Mahasiswa</h6>
    </div>
    <div class="card-body">
        <form action="/mhs/update/{{ $mahasiswa->nim }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>NIM</label>
                <input type="text" name="nim" class="form-control" value="{{ $mahasiswa->nim }}" readonly>
            </div>
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="nama_mhs" class="form-control" value="{{ $mahasiswa->nama_mhs }}" required>
            </div>
            <div class="form-group">
                <label>Tempat Lahir</label>
                <input type="text" name="tempat_lahir" class="form-control" value="{{ $mahasiswa->tempat_lahir }}" required>
            </div>
            <div class="form-group">
                <label>Tanggal Lahir</label>
                <input type="date" name="tgl_lahir" class="form-control" value="{{ $mahasiswa->tgl_lahir }}" required>
            </div>
            <div class="form-group">
                <select name="prodi_id" id="prodi_id" class="form-control">
                    <option value="{{ $s->prodi_id }}" selected>{{ $s->singkatan }}</option>
                    @foreach ($prodi as $p)
                    <option value="{{$p->kode_prodi}}">{{$p->singkatan}}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Tahun Masuk</label>
                <input type="number" name="th_masuk" class="form-control" value="{{ $mahasiswa->th_masuk }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Update Data</button>
            <a href="/mhs/show" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

@endsection