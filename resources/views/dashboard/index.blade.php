@extends('layouts.app')

@section('title','Dashboard')

@section('content')

<h3 class="mb-4">

    Dashboard

</h3>

<div class="row">

    <div class="col-md-6">

        <div class="card shadow-sm">

            <div class="card-body">

                <h5>Jumlah Mahasiswa</h5>

                <h2>{{ $jumlahMahasiswa }}</h2>

            </div>

        </div>

    </div>

    <div class="col-md-6">

        <div class="card shadow-sm">

            <div class="card-body">

                <h5>Jumlah Kegiatan</h5>

                <h2>{{ $jumlahKegiatan }}</h2>

            </div>

        </div>

    </div>

</div>

@endsection