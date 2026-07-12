<div class="mb-3">
    <label class="form-label">
        Nama Perusahaan <span class="text-danger">*</span>
    </label>

    <input
        type="text"
        name="nama"
        class="form-control @error('nama') is-invalid @enderror"
        value="{{ old('nama', $perusahaan->nama ?? '') }}"
        required
    />

    @error('nama')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">
        Alamat <span class="text-danger">*</span>
    </label>

    <textarea
        name="alamat"
        rows="4"
        class="form-control @error('alamat') is-invalid @enderror"
        required
    >
{{ old('alamat', $perusahaan->alamat ?? '') }}</textarea
    >

    @error('alamat')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<hr/>

<h5 class="mb-3">Pembimbing Lapangan</h5>

<div class="row">
    <div class="mb-3">
        <label class="form-label">
            Nama Pembimbing <span class="text-danger">*</span>
        </label>

        <input
            type="text"
            name="nama_pembimbing"
            class="form-control @error('nama_pembimbing') is-invalid @enderror"
            value="{{ old('nama_pembimbing', $perusahaan->nama_pembimbing ?? '') }}"
            required
        />

        @error('nama_pembimbing')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<hr/>

<div class="d-flex justify-content-between">
    <a href="{{ route('perusahaan.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i>
        Kembali
    </a>

    <button type="submit" class="btn btn-primary">
        <i class="bi bi-save"></i>
        Simpan
    </button>
</div>
