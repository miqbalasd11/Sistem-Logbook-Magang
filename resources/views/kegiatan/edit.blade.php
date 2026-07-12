@extends('layouts.app')

@section('title', 'Edit Kegiatan')

@section('content')

<div class="card shadow-sm">

    <div class="card-header bg-warning">

        <h4 class="mb-0">
            Edit Kegiatan Harian
        </h4>

    </div>

    <div class="card-body">

        <form
            action="{{ route('kegiatan.update',$kegiatan) }}"
            method="POST">

            @csrf
            @method('PUT')

            @include('kegiatan._form')

        </form>

    </div>

</div>

@endsection