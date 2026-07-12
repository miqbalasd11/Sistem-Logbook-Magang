@extends('layouts.app')

@section('title', 'Tambah Kegiatan')

@section('content')

<div class="card shadow-sm">

    <div class="card-header bg-primary text-white">

        <h4 class="mb-0">
            Tambah Kegiatan Harian
        </h4>

    </div>

    <div class="card-body">

        <form
            action="{{ route('kegiatan.store') }}"
            method="POST">

            @csrf

            @include('kegiatan._form')

        </form>

    </div>

</div>

@endsection