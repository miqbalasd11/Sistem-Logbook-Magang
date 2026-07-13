@extends('layouts.app')

@section('title','Tambah Dokumentasi')

@section('content')

<div class="card shadow-sm">

    <div class="card-header">

        <h4 class="mb-0">

            Tambah Dokumentasi

        </h4>

    </div>

    <form
        action="{{ route('dokumentasi.store') }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf

        <div class="card-body">

            @include('dokumentasi._form')

        </div>

        <div class="card-footer">

            <button class="btn btn-primary">

                Simpan

            </button>

            <a
                href="{{ route('dokumentasi.index') }}"
                class="btn btn-secondary">

                Kembali

            </a>

        </div>

    </form>

</div>

@endsection