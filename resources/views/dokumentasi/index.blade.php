@extends('layouts.app')

@section('title', 'Dokumentasi Kegiatan')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h3 class="mb-0">

        Dokumentasi Kegiatan

    </h3>

    <a
        href="{{ route('dokumentasi.create') }}"
        class="btn btn-primary">

        <i class="bi bi-plus-circle"></i>

        Tambah Dokumentasi

    </a>

</div>

<div class="card shadow-sm">

    <div class="card-body">

        <form
            method="GET"
            class="row g-2 mb-4">

            <div class="col-md-6">

                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Cari judul dokumentasi..."
                    value="{{ request('search') }}">

            </div>

            <div class="col-md-2">

                <button class="btn btn-primary w-100">

                    Cari

                </button>

            </div>

            <div class="col-md-2">

                <a
                    href="{{ route('dokumentasi.index') }}"
                    class="btn btn-secondary w-100">

                    Reset

                </a>

            </div>

        </form>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-primary text-center">

                    <tr>

                        <th width="60">

                            No

                        </th>

                        <th width="110">

                            Foto

                        </th>

                        <th>

                            Judul

                        </th>

                        <th>

                            Kegiatan

                        </th>

                        <th width="130">

                            Tanggal

                        </th>

                        <th width="170">

                            Aksi

                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($dokumentasi as $item)

                        <tr>

                            <td class="text-center">

                                {{ $loop->iteration + $dokumentasi->firstItem() - 1 }}

                            </td>

                            <td class="text-center">

                                <img
                                    src="{{ asset('storage/'.$item->foto) }}"
                                    width="80"
                                    class="img-thumbnail">

                            </td>

                            <td>

                                {{ $item->judul }}

                            </td>

                            <td>

                                {{ Str::limit($item->kegiatan->uraian_kegiatan,60) }}

                            </td>

                            <td class="text-center">

                                {{ $item->kegiatan->tanggal->format('d-m-Y') }}

                            </td>

                            <td class="text-center">

                                <a
                                    href="{{ route('dokumentasi.show',$item) }}"
                                    class="btn btn-info btn-sm">

                                    <i class="bi bi-eye"></i>

                                </a>

                                <a
                                    href="{{ route('dokumentasi.edit',$item) }}"
                                    class="btn btn-warning btn-sm">

                                    <i class="bi bi-pencil"></i>

                                </a>

                                <form
                                    action="{{ route('dokumentasi.destroy',$item) }}"
                                    method="POST"
                                    class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        onclick="return confirm('Hapus dokumentasi?')"
                                        class="btn btn-danger btn-sm">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="6"
                                class="text-center py-5">

                                Belum ada dokumentasi.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $dokumentasi->links() }}

    </div>

</div>

@endsection