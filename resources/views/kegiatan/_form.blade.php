<div class="mb-3">

    <label class="form-label">Mahasiswa</label>

    @foreach($mahasiswa as $item)

<div class="form-check">

    <input
        class="form-check-input"
        type="checkbox"
        name="mahasiswa_id[]"
        value="{{ $item->id }}"
        @checked(
            isset($kegiatan) &&
            $kegiatan->mahasiswa->contains($item->id)
        )
    >

    <label class="form-check-label">
        {{ $item->nim }} - {{ $item->nama }}
    </label>

</div>

@endforeach

    </select>

    @error('mahasiswa_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

<div class="mb-3">

    <label class="form-label">Tanggal</label>

    <input
        type="date"
        name="tanggal"
        class="form-control @error('tanggal') is-invalid @enderror"
        value="{{ old('tanggal', isset($kegiatan) ? $kegiatan->tanggal->format('Y-m-d') : '') }}"
        required>

</div>

<div class="mb-3">

    <label for="pic" class="form-label">PIC</label>

    <select
        name="pic"
        id="pic"
        class="form-select @error('pic') is-invalid @enderror"
        required>

        <option value="">-- Pilih PIC --</option>

        <option value="individu"
            @selected(old('pic', $kegiatan->pic ?? '') == 'individu')>
            Individu
        </option>

        <option value="team"
            @selected(old('pic', $kegiatan->pic ?? '') == 'team')>
            Team
        </option>

    </select>

    @error('pic')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

            </div>

<div class="mb-3">

    <label class="form-label">Uraian Kegiatan</label>

    <textarea
        name="uraian_kegiatan"
        rows="5"
        class="form-control"
        required>{{ old('uraian_kegiatan',$kegiatan->uraian_kegiatan ?? '') }}</textarea>

</div>

<div class="mb-3">

    <label class="form-label">Hasil Capaian</label>

    <select
        name="hasil_capaian"
        class="form-select @error('hasil_capaian') is-invalid @enderror"
        required>

        <option value="">-- Pilih Status --</option>

        <option value="proses"
            @selected(old('hasil_capaian', $kegiatan->hasil_capaian ?? '') == 'proses')>
            Dalam Proses
        </option>

        <option value="selesai"
            @selected(old('hasil_capaian', $kegiatan->hasil_capaian ?? '') == 'selesai')>
            Selesai
        </option>

        <option value="revisi"
            @selected(old('hasil_capaian', $kegiatan->hasil_capaian ?? '') == 'revisi')>
            Revisi
        </option>

        <option value="ditunda"
            @selected(old('hasil_capaian', $kegiatan->hasil_capaian ?? '') == 'ditunda')>
            Ditunda
        </option>

    </select>

    @error('hasil_capaian')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>

<div class="mb-4">

    <label class="form-label">Keterangan</label>

    <textarea
        name="keterangan"
        rows="3"
        class="form-control">{{ old('keterangan',$kegiatan->keterangan ?? '') }}</textarea>

</div>

<div class="d-flex justify-content-between">

    <a href="{{ route('kegiatan.index') }}"
       class="btn btn-secondary">

        Kembali

    </a>

    <button class="btn btn-primary">

        Simpan

    </button>

</div>