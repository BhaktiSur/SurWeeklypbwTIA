@extends('layouts.backend')

@section('title', 'Data Mahasiswa')

@section('content')
<div class="container mt-5">
    <h3>Data Mahasiswa</h3>

    <a href="/tambahmahasiswa" class="btn btn-success mt-4">
        Tambah Data
    </a>
    @if (session('success'))
    <div class="alert alert-success" role="alert">
        {{ session('success') }}
    </div>
    @endif
    <form action="{{ route('mahasiswa') }}" method="GET" class="mb-3">
        <div class="input-group mt-3">
            <input type="text" name="search" class="form-control" placeholder="Cari NIM/Nama/..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-primary">Cari</button>
            @if(request('search'))
            <a href="{{ route('mahasiswa') }}" class="btn btn-secondary">Reset</a>
            @endif
        </div>
    </form>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th scope="col">No</th>
                <th scope="col">Nama</th>
                <th scope="col">NIM</th>
                <th scope="col">Prodi</th>
                <th scope="col">Email</th>
                <th scope="col">No. Hp</th>
                <th scope="col">Foto</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($datas as $data)
            <tr>
                <th scope="row">{{ $datas->firstItem() + $loop->index }}</th>
                <td>{{ $data->nama }}</td>
                <td>{{ $data->nim }}</td>
                <td>{{ $data->prodi }}</td>
                <td>{{ $data->email }}</td>
                <td>{{ $data->nohp }}</td>
                <td><img src="images/{{ $data->foto }}" alt="Foto" width="150px"></td>
                <td>
                    <a href="/tampildata/{{ $data->id }}" type="button" class="btn btn-primary">Edit</a>
                    <a href="/deletedata/{{ $data->id }}" type="button" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="d-flex flex-column align-items-end mt-3 gap-2">

        <div class="pagination-area">
            {{ $datas->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>

        <small class="text-muted mb-0 text-end">
            Menampilkan
            <strong>{{ $datas->firstItem() ?? 0 }}–{{ $datas->lastItem() ?? 0 }}</strong>
            dari
            <strong>{{ $datas->total() }}</strong>
            data mahasiswa
        </small>

    </div>

    <style>
        .pagination-area p,
        .pagination-area .small.text-muted,
        .pagination-area .text-sm.text-gray-700 {
            display: none !important;
        }

        .pagination-area nav .pagination {
            margin-bottom: 0;
        }
    </style>
</div>
@endsection