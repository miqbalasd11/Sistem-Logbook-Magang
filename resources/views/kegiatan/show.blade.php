@extends('layouts.app') @section('title', 'Detail Kegiatan') @section('content')

<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Detail Kegiatan</h4>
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

                <td>{{ $kegiatan->tanggal->translatedFormat('d F Y') }}</td>
            </tr>

            <tr>
                <th>PIC</th>

                <td>
                    @if($kegiatan->pic == 'individu')

                    <span class="badge bg-success"> Individu </span>

                    @else

                    <span class="badge bg-warning text-dark"> Team </span>

                    @endif
                </td>
            </tr>

            <tr>
                <th>Uraian Kegiatan</th>

                <td>{!! nl2br(e($kegiatan->uraian_kegiatan)) !!}</td>
            </tr>

            <tr>
                <th>Hasil Capaian</th>

                <td>{!! nl2br(e($kegiatan->hasil_capaian)) !!}</td>
            </tr>

            <tr>
                <th>Keterangan</th>

                <td>
                    @if($kegiatan->keterangan) {!!
                    nl2br(e($kegiatan->keterangan)) !!} @else

                    <span class="text-muted">-</span>

                    @endif
                </td>
            </tr>

            <tr>
                <th>Dibuat</th>

                <td>{{ $kegiatan->created_at->format('d F Y H:i') }}</td>
            </tr>

            <tr>
                <th>Terakhir Diubah</th>

                <td>{{ $kegiatan->updated_at->format('d F Y H:i') }}</td>
            </tr>
        </table>
    </div>

    <hr class="my-4" />

    <div class="d-flex justify-content-between align-items-center mb-3" style="margin: 20px;">
        <h5 class="mb-0">Dokumentasi Kegiatan</h5>

        <a
            href="{{ route('dokumentasi.create', ['kegiatan_id' => $kegiatan->id]) }}"
            class="btn btn-primary btn-sm"
        >
            <i class="bi bi-plus-circle"></i>

            Tambah Dokumentasi
        </a>
    </div>

    @if($kegiatan->dokumentasi->isEmpty())

<div class="alert alert-light border text-center">

    Belum ada dokumentasi kegiatan.

</div>

@endif

    @if($kegiatan->dokumentasi->isNotEmpty())

<div class="row" style="margin: 15px;">

@foreach($kegiatan->dokumentasi as $item)

<div class="col-md-4 mb-4">

    <div class="card shadow-sm h-100">

        <img
            src="{{ asset('storage/'.$item->foto) }}"
            class="card-img-top"
            style="height:220px;object-fit:cover;">

        <div class="card-body">

            <h6>

                {{ $item->judul }}

            </h6>

            <p class="small text-muted">

                {{ Str::limit($item->keterangan,80) }}

            </p>

        </div>

        <div class="card-footer text-center">

            <a
                href="{{ route('dokumentasi.show',$item) }}"
                class="btn btn-info btn-sm">

                Lihat

            </a>

            <a
                href="{{ route('dokumentasi.edit',$item) }}"
                class="btn btn-warning btn-sm">

                Edit

            </a>

            <form
                action="{{ route('dokumentasi.destroy',$item) }}"
                method="POST"
                class="d-inline">

                @csrf
                @method('DELETE')

                <button
                    onclick="return confirm('Hapus dokumentasi?')"
                    class="btn btn-danger btn-sm">

                    Hapus

                </button>

            </form>

        </div>

    </div>

</div>

@endforeach

</div>

@endif
    

    <div class="card-footer d-flex justify-content-between">
        <a href="{{ route('kegiatan.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>

        <a
            href="{{ route('kegiatan.edit', $kegiatan) }}"
            class="btn btn-warning"
        >
            <i class="bi bi-pencil-square"></i>
            Edit
        </a>
    </div>
</div>

@endsection
