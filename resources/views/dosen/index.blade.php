@extends('layouts.app')

@section('title', 'Data Dosen')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h3 class="mb-0">
        Data Dosen Pembimbing
    </h3>

</div>

@if ($dosen)

<div class="card shadow-sm">

    <div class="card-header bg-primary text-white">

        <h5 class="mb-0">

            Profil dosen Pembimbing

        </h5>

    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-9">

                <table class="table table-borderless">

                    <tr>
                        <th width="220">Nama Dosen</th>
                        <td>{{ $dosen->nama }}</td>
                    </tr>

                    <tr>
                        <th>NIK</th>
                        <td>{{ $dosen->nik }}</td>
                    </tr>

                    

                 
                </table>

            </div>

        </div>

    </div>

    <div class="card-footer text-end">

        <a
            href="{{ route('dosen.edit',$dosen) }}"
            class="btn btn-warning">

            <i class="bi bi-pencil-square"></i>

            Edit Data

        </a>

    </div>

</div>

@else

<div class="card shadow-sm">

    <div class="card-body text-center py-5">

        <i class="bi bi-building display-1 text-secondary"></i>

        <h4 class="mt-4">

            Belum Ada Data Dosen

        </h4>

        <p class="text-muted">

            Silakan tambahkan data dosen terlebih dahulu.

        </p>

        <a
            href="{{ route('dosen.create') }}"
            class="btn btn-primary">

            <i class="bi bi-plus-circle"></i>

            Tambah Data

        </a>

    </div>

</div>

@endif

@endsection