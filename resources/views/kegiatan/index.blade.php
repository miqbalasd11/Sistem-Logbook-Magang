@extends('layouts.app') @section('title', 'Data Kegiatan') @section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Logbook Kegiatan</h3>

    <a href="{{ route('kegiatan.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i>
        Tambah Kegiatan
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-4">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Cari mahasiswa atau kegiatan..."
                    value="{{ request('search') }}"
                />
            </div>

            <div class="col-md-2">
                <button class="btn btn-primary w-100">Cari</button>
            </div>

            <div class="col-md-2">
                <a
                    href="{{ route('kegiatan.index') }}"
                    class="btn btn-secondary w-100"
                >
                    Reset
                </a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th width="60">No</th>
                        <th width="120">Tanggal</th>
                        <th>Mahasiswa</th>
                        <th width="120">PIC</th>
                        <th>Uraian Kegiatan</th>
                        <th>Hasil Capaian</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kegiatan as $item)

                    <tr>
                        <td>{{ $kegiatan->firstItem() + $loop->index }}</td>

                        <td>{{ $item->tanggal->translatedFormat('d F Y') }}</td>

                        <td>
                            @foreach($item->mahasiswa as $mahasiswa)

                            <span class="badge bg-primary mb-1">
                                {{ $mahasiswa->nim }} - {{ $mahasiswa->nama }}
                            </span>

                            <br />

                            @endforeach
                        </td>

                        <td>
                            @if($item->pic == 'individu')

                            <span class="badge bg-success"> Individu </span>

                            @else

                            <span class="badge bg-warning text-dark">
                                Team
                            </span>

                            @endif
                        </td>

                        <td>
                            {{
                            \Illuminate\Support\Str::limit($item->uraian_kegiatan,60)
                            }}
                        </td>

                        <td>
                            {{
                            \Illuminate\Support\Str::limit($item->hasil_capaian,50)
                            }}
                        </td>

                        <td>
                            <a
                                href="{{ route('kegiatan.show',$item) }}"
                                class="btn btn-info btn-sm"
                            >
                                <i class="bi bi-eye"></i>
                            </a>

                            <a
                                href="{{ route('kegiatan.edit',$item) }}"
                                class="btn btn-warning btn-sm"
                            >
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form
                                action="{{ route('kegiatan.destroy',$item) }}"
                                method="POST"
                                class="d-inline"
                            >
                                @csrf @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="
                                        return confirm(
                                            'Yakin ingin menghapus kegiatan ini?',
                                        );
                                    "
                                >
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="7" class="text-center">
                            Belum ada data kegiatan.
                        </td>
                    </tr>

                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $kegiatan->links() }}
    </div>
</div>

@endsection
