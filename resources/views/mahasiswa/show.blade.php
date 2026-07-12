@extends('layouts.app')

@section('title', 'Detail Mahasiswa')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h3 class="mb-0">
        Detail Mahasiswa
    </h3>

</div>

<div class="card shadow-sm">

    <div class="card-header bg-primary text-white">

        <h5 class="mb-0">
            Informasi Mahasiswa
        </h5>

    </div>

    <div class="card-body">

        <div class="row mb-3">

            <label class="col-md-3 fw-bold">
                Nama Mahasiswa
            </label>

            <div class="col-md-9">
                {{ $mahasiswa->nama }}
            </div>

        </div>

        <hr>

        <div class="row mb-3">

            <label class="col-md-3 fw-bold">
                NIM
            </label>

            <div class="col-md-9">
                {{ $mahasiswa->nim }}
            </div>

        </div>

        <hr>

        <div class="row mb-3">

            <label class="col-md-3 fw-bold">
                Program Studi
            </label>

            <div class="col-md-9">
                {{ $mahasiswa->program_studi }}
            </div>

        </div>

        <hr>

        <div class="row mb-3">

            <label class="col-md-3 fw-bold">
                Fakultas
            </label>

            <div class="col-md-9">
                {{ $mahasiswa->fakultas }}
            </div>

        </div>

        <hr>

        <div class="row mb-3">

            <label class="col-md-3 fw-bold">
                Universitas
            </label>

            <div class="col-md-9">
                {{ $mahasiswa->universitas }}
            </div>

        </div>

        <hr>

        <div class="row mb-3">

            <label class="col-md-3 fw-bold">
                Dibuat Pada
            </label>

            <div class="col-md-9">
                {{ $mahasiswa->created_at->translatedFormat('d F Y H:i') }}
            </div>

        </div>

        <hr>

        <div class="row">

            <label class="col-md-3 fw-bold">
                Terakhir Diubah
            </label>

            <div class="col-md-9">
                {{ $mahasiswa->updated_at->translatedFormat('d F Y H:i') }}
            </div>

        </div>

    </div>

    <div class="card-footer d-flex justify-content-between">

        <a
            href="{{ route('mahasiswa.index') }}"
            class="btn btn-secondary">

            <i class="bi bi-arrow-left"></i>
            Kembali

        </a>

        <a
            href="{{ route('mahasiswa.edit', $mahasiswa) }}"
            class="btn btn-warning">

            <i class="bi bi-pencil-square"></i>
            Edit

        </a>

    </div>
</div>

@endsection