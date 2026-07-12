<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8" />
        <title>Logbook Kegiatan</title>

        <style>
            @page {
                margin: 2.5cm 2cm;
            }

            body {
                font-family: "Times New Roman", serif;
                font-size: 12pt;
                color: #000;
                line-height: 1.4;
            }

            * {
                box-sizing: border-box;
            }

            .header {
                text-align: center;
                margin-bottom: 20px;
            }

            .header h2 {
                margin: 0;
                font-size: 14pt;
                font-weight: bold;
            }

            .header h3 {
                margin: 3px 0;
                font-size: 12pt;
                font-weight: bold;
            }

            .identitas {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 20px;
            }

            .identitas td {
                padding: 4px 0;
                vertical-align: top;
            }

            .identitas .label {
                width: 150px;
            }

            .identitas .colon {
                width: 20px;
            }

            .bulan {
                margin: 20px 0 10px;
                font-weight: bold;
            }

            .logbook {
                width: 100%;
                border-collapse: collapse;
            }

            .logbook th,
            .logbook td {
                border: 1px solid #000;
                padding: 6px;
                vertical-align: top;
            }

            .logbook th {
                text-align: center;
                font-weight: bold;
            }

            .text-center {
                text-align: center;
            }


            }
            .logbook thead {
                background-color: #c6c6c6;
            }
        </style>
    </head>

    <body>
        <div class="header">
            <h2>LOGBOOK KEGIATAN</h2>
            <h3>KULIAH KERJA LAPANGAN T.A 2026/2027</h3>
            <h3>
                PROGRAM STUDI {{ strtoupper($mahasiswa->first()?->program_studi
                ?? '-') }}
            </h3>
            <h3>{{ strtoupper($mahasiswa->first()?->fakultas ?? '-') }}</h3>
            <h3>{{ strtoupper($mahasiswa->first()?->universitas ?? '-') }}</h3>
        </div>

        <table class="identitas">
            <tr>
                <td class="label">Identitas</td>
                <td class="colon">:</td>
                <td>
                    @foreach($mahasiswa as $m) {{ $loop->iteration }}. {{
                    $m->nama }} / {{ $m->nim }}<br />
                    @endforeach
                </td>
            </tr>

            <tr>
                <td class="label">Nama Perusahaan</td>
                <td class="colon">:</td>
                <td>{{ $perusahaan->nama ?? '-' }}</td>
            </tr>

            <tr>
                <td class="label">Alamat Perusahaan</td>
                <td class="colon">:</td>
                <td>{{ $perusahaan->alamat ?? '-' }}</td>
            </tr>
        </table>

        <div class="bulan">
            Bulan : {{ $namaBulan ?? '-' }} {{ $tahun ?? '' }}
        </div>

        <table class="logbook">
            <thead>
                <tr>
                    <th width="5%">NO</th>
                    <th width="15%">HARI / TANGGAL</th>
                    <th width="25%">
                        PIC (NAMA<br />
                        MHS/TIM)
                    </th>
                    <th width="40%">URAIAN KEGIATAN</th>
                    <th width="15%">HASIL CAPAIAN</th>
                </tr>
            </thead>

            <tbody>
                @forelse($kegiatan as $item)

                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>

                    <td>
                        {{ $item->tanggal->translatedFormat('l') }}
                        <br />
                        {{ $item->tanggal->translatedFormat('d M Y') }}
                    </td>

                    <td>
                        @if($item->pic === 'team') {{ $item->pic_label }} @else
                        {{ $item->mahasiswa->pluck('nama')->join(', ') }} @endif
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
                        ucfirst(trim($line)))->implode("\n"))) !!} @endif
                    </td>

                    <td class="text-center">
                        {{ $item->hasil_capaian_label }}
                    </td>
                </tr>

                @empty

                <tr>
                    <td colspan="5" class="text-center">
                        Belum ada data kegiatan.
                    </td>
                </tr>

                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 40px; margin-left: 30px">
            <!-- Judul Penandatangan -->
            <table width="100%" style="border: none; border-collapse: collapse">
                <tr>
                    <td width="60%" style="border: none"></td>

                    <td width="40%" style="border: none; text-align: center">
                        Yogyakarta, {{
                        \Carbon\Carbon::now()->translatedFormat('d F Y') }}
                    </td>
                </tr>

                <tr>
                    <td width="60%" style="border: none; text-align: left">
                        Dosen Pembimbing
                    </td>

                    <td width="40%" style="border: none; text-align: center">
                        Pembimbing Lapangan
                    </td>
                </tr>

                <!-- Ruang tanda tangan -->
                <tr>
                    <td style="border: none; height: 90px"></td>

                    <td style="border: none"></td>
                </tr>

                <!-- Nama -->
                <tr>
                    <td style="border: none; text-align: left">
                        <strong>{{ $dosen->nama ?? '-' }}</strong>
                    </td>

                    <td style="border: none; text-align: center">
                        <strong
                            >{{ $perusahaan->nama_pembimbing ?? '-' }}</strong
                        >
                    </td>
                </tr>

                <!-- NIK -->
                <tr>
                    <td style="border: none; text-align: left">
                        NIK : {{ $dosen->nik ?? '-' }}
                    </td>

                    <td style="border: none"></td>
                </tr>
            </table>
        </div>
    </body>
</html>
