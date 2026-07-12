@extends('layouts.app')

@section('title', 'Edit Mahasiswa')

@section('content')

<div class="card shadow-sm">

    <div class="card-header">

        <h4 class="mb-0">

            Edit Mahasiswa

        </h4>

    </div>

    <div class="card-body">

        <form
            action="{{ route('mahasiswa.update', $mahasiswa) }}"
            method="POST">

            @csrf
            @method('PUT')

            @include('mahasiswa._form')

        </form>

    </div>

</div>

@endsection