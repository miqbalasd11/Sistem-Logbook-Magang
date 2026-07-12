@extends('layouts.app')

@section('title', 'Detail Kegiatan')

@section('content')

<div class="card shadow-sm">

    <div class="card-header bg-primary text-white">

        <h4 class="mb-0">
            Detail Kegiatan
        </h4>

    </div>

    <div class="card-body">

        <table class="table table-bordered align-middle">

            <tr>

                <th width="220">Mahasiswa</th>

                <td>

                    @foreach($kegiatan->mahasiswa as $mahasiswa)

                        <div class="mb-2">

                            <span class="badge bg-primary">

                                {{ $mahasiswa->nim }}

                            </span>

                            {{ $mahasiswa->nama }}

                        </div>

                    @endforeach

                </td>

            </tr>

            <tr>

                <th>Tanggal</th>

                <td>

                    {{ $kegiatan->tanggal->translatedFormat('d F Y') }}

                </td>

            </tr>

            <tr>

                <th>PIC</th>

                <td>

                    @if($kegiatan->pic == 'individu')

                        <span class="badge bg-success">

                            Individu

                        </span>

                    @else

                        <span class="badge bg-warning text-dark">

                            Team

                        </span>

                    @endif

                </td>

            </tr>

            <tr>

                <th>Uraian Kegiatan</th>

                <td>

                    {!! nl2br(e($kegiatan->uraian_kegiatan)) !!}

                </td>

            </tr>

            <tr>

                <th>Hasil Capaian</th>

                <td>

                    {!! nl2br(e($kegiatan->hasil_capaian)) !!}

                </td>

            </tr>

            <tr>

                <th>Keterangan</th>

                <td>

                    @if($kegiatan->keterangan)

                        {!! nl2br(e($kegiatan->keterangan)) !!}

                    @else

                        <span class="text-muted">-</span>

                    @endif

                </td>

            </tr>

            <tr>

                <th>Dibuat</th>

                <td>

                    {{ $kegiatan->created_at->format('d F Y H:i') }}

                </td>

            </tr>

            <tr>

                <th>Terakhir Diubah</th>

                <td>

                    {{ $kegiatan->updated_at->format('d F Y H:i') }}

                </td>

            </tr>

        </table>

    </div>

    <div class="card-footer d-flex justify-content-between">

        <a
            href="{{ route('kegiatan.index') }}"
            class="btn btn-secondary">

            <i class="bi bi-arrow-left"></i>
            Kembali

        </a>

        <a
            href="{{ route('kegiatan.edit', $kegiatan) }}"
            class="btn btn-warning">

            <i class="bi bi-pencil-square"></i>
            Edit

        </a>

    </div>

</div>

@endsection