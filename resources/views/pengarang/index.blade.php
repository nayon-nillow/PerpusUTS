@extends('master.master2')
@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Data Pengarang</h1>
    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <a href="{{ route('pengarang.create') }}" class="btn btn-primary mb-3">Tambah Pengarang</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Kebangsaan</th>
                <th>Biodata</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($post as $p)
            <tr>
                <td>{{ $p->nama }}</td>
                <td>{{ $p->kebangsaan }}</td>
                <td>{{ $p->biodata }}</td>
                <td>
                    <a href="{{ route('pengarang.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('pengarang.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection