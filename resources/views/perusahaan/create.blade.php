@extends('layouts.app')

@section('title', 'Tambah Data Perusahaan')

@section('content')

<div class="card shadow-sm">

    <div class="card-header bg-primary text-white">

        <h4 class="mb-0">

            Tambah Data Perusahaan

        </h4>

    </div>

    <div class="card-body">

        <form
            action="{{ route('perusahaan.store') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            @include('perusahaan._form')

        </form>

    </div>

</div>

@endsection