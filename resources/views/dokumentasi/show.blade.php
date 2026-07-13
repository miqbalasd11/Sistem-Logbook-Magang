@extends('layouts.app')

@section('title','Detail Dokumentasi')

@section('content')

<div class="card shadow-sm">

    <div class="card-header">

        <h4>

            Detail Dokumentasi

        </h4>

    </div>

    <div class="card-body">

        <div class="text-center mb-4">

            <img
                src="{{ asset('storage/'.$dokumentasi->foto) }}"
                class="img-fluid rounded shadow"
                style="max-height:500px;">

        </div>

        <table class="table table-bordered">

            <tr>

                <th width="220">

                    Judul

                </th>

                <td>

                    {{ $dokumentasi->judul }}

                </td>

            </tr>

            <tr>

                <th>

                    Tanggal

                </th>

                <td>

                    {{ $dokumentasi->kegiatan->tanggal->translatedFormat('d F Y') }}

                </td>

            </tr>

            <tr>

                <th>

                    Uraian Kegiatan

                </th>

                <td>

                    {{ $dokumentasi->kegiatan->uraian_kegiatan }}

                </td>

            </tr>

            <tr>

                <th>

                    Keterangan

                </th>

                <td>

                    {{ $dokumentasi->keterangan ?: '-' }}

                </td>

            </tr>

        </table>

    </div>

    <div class="card-footer">

        <a
            href="{{ route('dokumentasi.index') }}"
            class="btn btn-secondary">

            Kembali

        </a>

        <a
            href="{{ route('dokumentasi.edit',$dokumentasi) }}"
            class="btn btn-warning">

            Edit

        </a>

    </div>

</div>

@endsection