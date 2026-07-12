@extends('layouts.app')

@section('title', 'Logbook Magang')

@section('content')

<div class="container">

    <div class="row justify-content-center">

        <div class="col-lg-6">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">

                    <h4 class="mb-0">

                        Filter Logbook Magang

                    </h4>

                </div>

                <div class="card-body">

                    <form method="GET"
                          action="{{ route('logbook.preview') }}">

                        <div class="mb-3">

                            <label class="form-label">

                                Bulan

                            </label>

                            <select
                                name="bulan"
                                class="form-select"
                                required>

                                <option value="">

                                    -- Pilih Bulan --

                                </option>

                                @foreach(range(1,12) as $bulan)

                                    <option
                                        value="{{ $bulan }}"
                                        @selected(old('bulan')==$bulan)>

                                        {{ \Carbon\Carbon::create()
                                            ->month($bulan)
                                            ->translatedFormat('F') }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <div class="mb-4">

                            <label class="form-label">

                                Tahun

                            </label>

                            <select
                                name="tahun"
                                class="form-select"
                                required>

                                @for($tahun=date('Y')-2;$tahun<=date('Y')+2;$tahun++)

                                    <option
                                        value="{{ $tahun }}">

                                        {{ $tahun }}

                                    </option>

                                @endfor

                            </select>

                        </div>

                        <div class="d-grid">

                            <button
                                class="btn btn-primary">

                                Preview Logbook

                            </button>

                        </div>

                    </form>

                    <hr>

                    <form method="GET"
                          action="{{ route('logbook.pdf') }}">

                        <input
                            type="hidden"
                            id="bulan_pdf"
                            name="bulan">

                        <input
                            type="hidden"
                            id="tahun_pdf"
                            name="tahun">

                        <button
                            type="submit"
                            class="btn btn-danger w-100">

                            Export PDF

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

const bulan=document.querySelector('select[name=bulan]');
const tahun=document.querySelector('select[name=tahun]');

bulan.addEventListener('change',sinkron);
tahun.addEventListener('change',sinkron);

function sinkron(){

    document.getElementById('bulan_pdf').value=bulan.value;
    document.getElementById('tahun_pdf').value=tahun.value;

}

sinkron();

</script>

@endsection