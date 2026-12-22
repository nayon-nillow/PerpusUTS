@extends('master.master2')
@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Pengarang</h1>
    <form action="{{ route('pengarang.update', $pengarang->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ $pengarang->nama }}" required>
        </div>
        <div class="form-group">
            <label>Kebangsaan</label>
            <input type="text" name="kebangsaan" class="form-control" value="{{ $pengarang->kebangsaan }}">
        </div>
        <div class="form-group">
            <label>Biodata</label>
            <textarea name="biodata" class="form-control" rows="3">{{ $pengarang->biodata }}</textarea>
        </div>

        @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('pengarang.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection