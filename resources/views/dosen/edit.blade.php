@extends('layouts.app')

@section('title','Edit Dosen')

@section('content')

<div class="card shadow-sm">

    <div class="card-header">

        <h4>Edit Dosen</h4>

    </div>

    <div class="card-body">

        <form
            action="{{ route('dosen.update',$dosen) }}"
            method="POST">

            @csrf
            @method('PUT')

            @include('dosen._form')

        </form>

    </div>

</div>

@endsection