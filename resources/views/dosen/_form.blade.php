<div class="mb-3">

    <label class="form-label">Nama</label>

    <input
        type="text"
        name="nama"
        class="form-control @error('nama') is-invalid @enderror"
        value="{{ old('nama',$dosen->nama ?? '') }}"
        required>

    @error('nama')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

<div class="mb-3">

    <label class="form-label">NIK</label>

    <input
        type="number"
        name="nik"
        oninput="if(this.value.length > 16) { this.value = this.value.slice(0, 16); }"
        class="form-control @error('nik') is-invalid @enderror"
        value="{{ old('nik',$dosen->nik ?? '') }}"
        required>

    @error('nik')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>



<div class="d-flex justify-content-between">

    <a
        href="{{ route('dosen.index') }}"
        class="btn btn-secondary">

        Kembali

    </a>

    <button
        class="btn btn-primary">

        Simpan

    </button>

</div>