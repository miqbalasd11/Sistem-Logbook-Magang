@extends('layouts.app')

@section('title', 'Edit Data Perusahaan')

@section('content')

<div class="card shadow-sm">

    <div class="card-header bg-warning">

        <h4 class="mb-0">
            Edit Data Perusahaan
        </h4>

    </div>

    <div class="card-body">

        <form
            action="{{ route('perusahaan.update', $perusahaan) }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf
            @method('PUT')

            @include('perusahaan._form')

        </form>

    </div>

</div>

@endsection