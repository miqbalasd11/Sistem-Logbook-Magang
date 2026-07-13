@extends('layouts.app')

@section('title','Edit Dokumentasi')

@section('content')

<div class="card shadow-sm">

    <div class="card-header">

        <h4 class="mb-0">

            Edit Dokumentasi

        </h4>

    </div>

    <form
        action="{{ route('dokumentasi.update',$dokumentasi) }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="card-body">

            @include('dokumentasi._form')

        </div>

        <div class="card-footer">

            <button class="btn btn-warning">

                Update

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