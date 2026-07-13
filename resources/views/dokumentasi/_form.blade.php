<div class="mb-3">

    <label class="form-label">
        Kegiatan
    </label>

    <select
        name="kegiatan_id"
        class="form-select @error('kegiatan_id') is-invalid @enderror"
        required>

        <option value="">
            -- Pilih Kegiatan --
        </option>

        @foreach($kegiatan as $item)

            <option
    value="{{ $item->id }}"
    @selected(
        old(
            'kegiatan_id',
            $dokumentasi->kegiatan_id ?? $selectedKegiatan ?? ''
        ) == $item->id
    )>

    {{ $item->tanggal->format('d-m-Y') }}

    -

    {{ Str::limit($item->uraian_kegiatan,60) }}

            </option>

        @endforeach

    </select>

    @error('kegiatan_id')

        <div class="invalid-feedback">

            {{ $message }}

        </div>

    @enderror

</div>

<div class="mb-3">

    <label class="form-label">

        Judul Dokumentasi

    </label>

    <input
        type="text"
        name="judul"
        class="form-control @error('judul') is-invalid @enderror"
        value="{{ old('judul',$dokumentasi->judul ?? '') }}"
        required>

    @error('judul')

        <div class="invalid-feedback">

            {{ $message }}

        </div>

    @enderror

</div>

<div class="mb-3">

    <label class="form-label">

        Foto

    </label>

    <input
        type="file"
        name="foto"
        class="form-control @error('foto') is-invalid @enderror"
        accept=".jpg,.jpeg,.png,.webp">

    @isset($dokumentasi)

        <small class="text-muted">

            Kosongkan jika tidak ingin mengganti foto.

        </small>

    @endisset

    @error('foto')

        <div class="invalid-feedback">

            {{ $message }}

        </div>

    @enderror

</div>

<div class="mb-3">

    <label class="form-label">

        Keterangan

    </label>

    <textarea
        name="keterangan"
        rows="4"
        class="form-control">{{ old('keterangan',$dokumentasi->keterangan ?? '') }}</textarea>

</div>