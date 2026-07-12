@extends('layouts.app')

@section('title', 'Tambah Mahasiswa')

@section('content')

<div class="card shadow-sm">

    <div class="card-header">

        <h4 class="mb-0">

            Tambah Mahasiswa

        </h4>

    </div>

    <div class="card-body">

        <form
            action="{{ route('mahasiswa.store') }}"
            method="POST">

            @csrf

            @include('mahasiswa._form')

        </form>

    </div>

</div>

@endsection