<div class="row">

    <div class="col-md-6 mb-3">

        <label class="form-label">
            Nama Mahasiswa
        </label>

        <input
            type="text"
            name="nama"
            class="form-control @error('nama') is-invalid @enderror"
            value="{{ old('nama', $mahasiswa->nama ?? '') }}"
            required>

        @error('nama')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>
    

    <div class="col-md-6 mb-3">

    <label class="form-label">
        NIM
    </label>

    <input
        type="text"
        name="nim"
        inputmode="numeric"
        oninput="this.value = this.value.replace(/[^0-9.]/g, '').slice(0, 15);"
        class="form-control @error('nim') is-invalid @enderror"
        value="{{ old('nim', $mahasiswa->nim ?? '') }}"
        required>

    @error('nim')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>


</div>

<div class="row">

    <div class="col-md-6 mb-3">

        <label class="form-label">
            Program Studi
        </label>

        <input
            type="text"
            name="program_studi"
            class="form-control @error('program_studi') is-invalid @enderror"
            value="{{ old('program_studi', $mahasiswa->program_studi ?? '') }}"
            required>

        @error('program_studi')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

    <div class="col-md-6 mb-3">

        <label class="form-label">
            Fakultas
        </label>

        <input
            type="text"
            name="fakultas"
            class="form-control @error('fakultas') is-invalid @enderror"
            value="{{ old('fakultas', $mahasiswa->fakultas ?? '') }}"
            required>

        @error('fakultas')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

</div>

<div class="mb-3">

    <label class="form-label">
        Universitas
    </label>

    <input
        type="text"
        name="universitas"
        class="form-control @error('universitas') is-invalid @enderror"
        value="{{ old('universitas', $mahasiswa->universitas ?? '') }}"
        required>

    @error('universitas')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>


<div class="d-flex justify-content-between">

    <a href="{{ route('mahasiswa.index') }}"
       class="btn btn-secondary">

        <i class="bi bi-arrow-left"></i>
        Kembali

    </a>

    <button type="submit"
            class="btn btn-primary">

        <i class="bi bi-save"></i>
        Simpan

    </button>

</div>