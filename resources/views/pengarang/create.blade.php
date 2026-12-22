@extends('master.master2')
@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Tambah Pengarang</h1>
    <form action="{{ route('pengarang.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Kebangsaan</label>
            <input type="text" name="kebangsaan" class="form-control">
        </div>
        <div class="form-group">
            <label>Biodata</label>
            <textarea name="biodata" class="form-control" rows="3"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('pengarang.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection