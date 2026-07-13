@extends('layouts.app')

@section('title','Dashboard')

@section('content')

<div class="row">

    <div class="col-md-3 mb-3">

        <div class="card border-primary shadow-sm">

            <div class="card-body text-center">

                <h1>{{ $totalMahasiswa }}</h1>

                <h6>Total Mahasiswa</h6>

            </div>

        </div>

    </div>

    <div class="col-md-3 mb-3">

        <div class="card border-success shadow-sm">

            <div class="card-body text-center">

                <h1>{{ $totalKegiatan }}</h1>

                <h6>Total Kegiatan</h6>

            </div>

        </div>

    </div>

    <div class="col-md-3 mb-3">

        <div class="card border-warning shadow-sm">

            <div class="card-body text-center">

                <h1>{{ $totalDokumentasi }}</h1>

                <h6>Total Dokumentasi</h6>

            </div>

        </div>

    </div>

    <div class="col-md-3 mb-3">

        <div class="card border-danger shadow-sm">

            <div class="card-body text-center">

                <h1>{{ $totalPerusahaan }}</h1>

                <h6>Perusahaan</h6>

            </div>

        </div>

    </div>

</div>

<div class="card shadow-sm mt-4">

    <div class="card-header">

        <strong>Kegiatan Terbaru</strong>

    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <thead>

            <tr>

                <th>Tanggal</th>
                <th>Mahasiswa</th>
                <th>PIC</th>
                <th>Hasil</th>

            </tr>

            </thead>

            <tbody>

            @foreach($kegiatanTerbaru as $item)

                <tr>

                    <td>

                        {{ $item->tanggal->format('d-m-Y') }}

                    </td>

                    <td>

                        @foreach($item->mahasiswa as $m)

                            {{ $m->nama }}<br>

                        @endforeach

                    </td>

                    <td>

                        {{ $item->pic_label }}

                    </td>

                    <td>

                        {{ $item->hasil_capaian_label }}

                    </td>

                </tr>

            @endforeach

            </tbody>

        </table>

    </div>

</div>

    <div class="row mt-4">

    <div class="col-md-8">

        <div class="card shadow-sm">

            <div class="card-header">

                <strong>Grafik Kegiatan per Bulan</strong>

            </div>

            <div class="card-body">

                <canvas id="chartBulanan"></canvas>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card shadow-sm">

            <div class="card-header">

                <strong>Hasil Capaian</strong>

            </div>

            <div class="card-body">

                <canvas id="chartStatus"></canvas>

            </div>

        </div>

    </div>

    </div>

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const namaBulan = [
    '',
    'Jan',
    'Feb',
    'Mar',
    'Apr',
    'Mei',
    'Jun',
    'Jul',
    'Ags',
    'Sep',
    'Okt',
    'Nov',
    'Des'
];

const dataBulanan = [];

for(let i=1;i<=12;i++){

    dataBulanan.push(
        {{ json_encode($grafikBulanan) }}[i] ?? 0
    );

}

new Chart(document.getElementById('chartBulanan'),{

    type:'bar',

    data:{

        labels:namaBulan.slice(1),

        datasets:[{

            label:'Jumlah Kegiatan',

            data:dataBulanan,

            backgroundColor:'#0d6efd'

        }]

    },

    options:{

        responsive:true,

        plugins:{
            legend:{
                display:false
            }
        }

    }

});

new Chart(document.getElementById('chartStatus'),{

    type:'pie',

    data:{

        labels:[
            'Dalam Proses',
            'Selesai',
            'Revisi',
            'Ditunda'
        ],

        datasets:[{

            data:[

                {{ $status['proses'] ?? 0 }},

                {{ $status['selesai'] ?? 0 }},

                {{ $status['revisi'] ?? 0 }},

                {{ $status['ditunda'] ?? 0 }}

            ],

            backgroundColor:[
                '#fffb00',
                '#00fc87',
                '#0dcaf0',
                '#dc3545'
            ]

        }]

    },

    options:{
        responsive:true
    }

});

</script>

@endpush



@stack('scripts')



@endsection