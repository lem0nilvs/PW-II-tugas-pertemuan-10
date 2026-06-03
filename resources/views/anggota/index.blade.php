@extends('layouts.app')

@section('content')

<h3 class="mb-3">Daftar Anggota Perpustakaan</h3>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Kode Anggota</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach($anggota_list as $a)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $a['kode'] }}</td>
            <td>{{ $a['nama'] }}</td>
            <td>{{ $a['email'] }}</td>

            <td>
                <span class="badge bg-{{ $a['status'] == 'Aktif' ? 'success' : 'danger' }}">
                    {{ $a['status'] }}
                </span>
            </td>

            <td>
                <a href="{{ route('anggota.show', $a['id']) }}"
                   class="btn btn-primary btn-sm">
                    Detail
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection