@extends('layouts.app')

@section('title', 'Data Mahasiswa')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Data Mahasiswa</h3>

    <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i>
        Tambah Mahasiswa
    </a>
</div>

<div class="card shadow-sm">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-primary">

                <tr>

                    <th width="60">No</th>

                    <th>NIM</th>

                    <th>Nama</th>

                    <th>Program Studi</th>

                    <th>Fakultas</th>

                    <th width="180">Aksi</th>

                </tr>

                </thead>

                <tbody>

                @forelse($mahasiswa as $item)

                    <tr>

                        <td>

                            {{ $loop->iteration + ($mahasiswa->firstItem() - 1) }}

                        </td>

                        <td>{{ $item->nim }}</td>

                        <td>{{ $item->nama }}</td>

                        <td>{{ $item->program_studi }}</td>

                        <td>{{ $item->fakultas }}</td>

                        <td>

                            <a href="{{ route('mahasiswa.show', $item) }}"
                               class="btn btn-info btn-sm">

                                <i class="bi bi-eye"></i>

                            </a>

                            <a href="{{ route('mahasiswa.edit', $item) }}"
                               class="btn btn-warning btn-sm">

                                <i class="bi bi-pencil"></i>

                            </a>

                            <form action="{{ route('mahasiswa.destroy', $item) }}"
                                  method="POST"
                                  class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button
                                    onclick="return confirm('Yakin ingin menghapus data ini?')"
                                    class="btn btn-danger btn-sm">

                                    <i class="bi bi-trash"></i>

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="text-center py-4">

                            Belum ada data mahasiswa.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        {{ $mahasiswa->links() }}

    </div>

</div>

@endsection