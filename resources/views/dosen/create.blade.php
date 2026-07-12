@extends('layouts.app')

@section('title','Tambah Dosen')

@section('content')

<div class="card shadow-sm">

    <div class="card-header">

        <h4>Tambah Dosen</h4>

    </div>

    <div class="card-body">

        <form
            action="{{ route('dosen.store') }}"
            method="POST">

            @csrf

            @include('dosen._form')

        </form>

    </div>

</div>

@endsection