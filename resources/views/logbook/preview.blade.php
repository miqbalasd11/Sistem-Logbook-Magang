@extends('layouts.app') @section('title', 'Preview Logbook') @section('content')

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">Preview Logbook Magang</h3>

        <div>
            <a href="{{ route('logbook.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i>

                Kembali
            </a>

            <a
                href="{{ route('logbook.pdf',[
                    'bulan'=>$bulan,
                    'tahun'=>$tahun
                ]) }}"
                class="btn btn-danger"
            >
                <i class="bi bi-file-earmark-pdf"></i>

                Export PDF
            </a>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <div class="text-center mb-5">
                <h3 class="fw-bold">LOGBOOK KEGIATAN</h3>

                <h5>KULIAH KERJA LAPANGAN</h5>

                <h5>PROGRAM STUDI {{ $mahasiswa->first()?->program_studi }}</h5>

                <h5>{{ strtoupper($mahasiswa->first()?->fakultas) }}</h5>

                <h5>{{ strtoupper($mahasiswa->first()?->universitas) }}</h5>
            </div>

            <table class="table table-borderless w-75">
                <tr>
                    <td width="220">Identitas</td>

                    <td width="20">:</td>

                    <td>
                        @foreach($mahasiswa as $m) {{ $loop->iteration }}. {{
                        $m->nama }} / {{ $m->nim }}

                        <br />

                        @endforeach
                    </td>
                </tr>

                <tr>
                    <td>Nama Perusahaan</td>

                    <td>:</td>

                    <td>{{ $perusahaan?->nama }}</td>
                </tr>

                <tr>
                    <td>Alamat Perusahaan</td>

                    <td>:</td>

                    <td>{{ $perusahaan?->alamat }}</td>
                </tr>

                <tr>
                    <td>Bulan</td>

                    <td>:</td>

                    <td>{{ $namaBulan }} {{ $tahun }}</td>
                </tr>
            </table>

            <hr class="my-4" />

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th width="60">No</th>

                            <th width="170">Hari / Tanggal</th>

                            <th width="220">PIC</th>

                            <th>Uraian Kegiatan</th>

                            <th width="170">Hasil Capaian</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($kegiatan as $item)

                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>

                            <td>
                                {{ $item->tanggal->translatedFormat('l') }}

                                <br />

                                {{ $item->tanggal->translatedFormat('d F Y') }}
                            </td>

                            <td>
                                @if($item->pic === 'team') {{ $item->pic_label
                                }} @else {{
                                $item->mahasiswa->pluck('nama')->join(', ') }}
                                @endif
                            </td>
                            <td>
                                {!! nl2br(e(collect(explode("\n",
                                $item->uraian_kegiatan))->map(fn($line) =>
                                ucfirst(trim($line)))->implode("\n"))) !!}
                                @if($item->keterangan)
                                <br /><br />
                                <strong>Keterangan :</strong>
                                <br />
                                {!! nl2br(e(collect(explode("\n",
                                $item->keterangan))->map(fn($line) =>
                                ucfirst(trim($line)))->implode("\n"))) !!}
                                @endif
                            </td>

                            <td class="text-center">
                                {{ $item->hasil_capaian_label }}
                            </td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="5" class="text-center py-5">
                                Belum ada data kegiatan.
                            </td>
                        </tr>

                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-5">
                <table class="table table-borderless">
                    <tr>
                        <td width="50%" class="text-center">
                            Mengetahui,

                            <br />

                            Dosen Pembimbing

                            <br /><br /><br /><br /><br />

                            <strong> {{ $dosen->nama ?? '-' }} </strong>

                            <br />

                            NIK. {{ $dosen->nik ?? '-' }}
                        </td>

                        <td width="50%" class="text-center">
                            Mengetahui,

                            <br />

                            Pembimbing Lapangan

                            <br /><br /><br /><br /><br />

                            <strong>
                                {{ $perusahaan->nama_pembimbing ?? '-' }}
                            </strong>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection
