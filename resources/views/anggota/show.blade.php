@extends('layouts.app')

@section('content')

<h2 class="mb-4">
    Detail Anggota
</h2>

<div class="card">
    <div class="card-header bg-primary text-white">
        Informasi Anggota
    </div>

    <div class="card-body">

        <p>
            <strong>Kode Anggota:</strong>
            {{ $anggota['kode'] }}
        </p>

        <p>
            <strong>Nama Lengkap:</strong>
            {{ $anggota['nama'] }}
        </p>

        <p>
            <strong>Email:</strong>
            {{ $anggota['email'] }}
        </p>

        <p>
            <strong>Telepon:</strong>
            {{ $anggota['telepon'] }}
        </p>

        <p>
            <strong>Alamat:</strong>
            {{ $anggota['alamat'] }}
        </p>

        <p>
            <strong>Status:</strong>

            @if($anggota['status'] == 'Aktif')
                <span class="badge bg-success">
                    Aktif
                </span>
            @else
                <span class="badge bg-danger">
                    Nonaktif
                </span>
            @endif
        </p>

        <a href="{{ route('anggota.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </div>
</div>

@endsection