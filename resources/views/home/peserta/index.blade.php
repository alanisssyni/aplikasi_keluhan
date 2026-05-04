@extends('layouts.master') 

@section('content')

<style>
.card {
    border-radius: 12px;
}

.page-title {
    font-weight: 700;
    color: #374151;
    letter-spacing: 0.3px;
}

/* BUTTON */
.btn-soft {
    background: linear-gradient(90deg, #1f6feb, #20c4b4);
    color: #fff;
    border-radius: 10px;
    padding: 9px 14px;
    border: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-weight: 600;
}

.btn-soft:hover {
    background: linear-gradient(90deg, #1d4ed8, #1aa7b8);
    color: #fff;
}

/* SEARCH BUTTON */
.btn-outline-secondary {
    border-radius: 10px;
    border: 1px solid #d1d5db;
    color: #6b7280;
    font-weight: 600;
}

.btn-outline-secondary:hover {
    background: #f3f4f6;
    color: #374151;
}

/* INPUT */
.form-control {
    border-radius: 10px;
    padding: 10px 12px;
}

/* TABLE */
.table-wrap {
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    overflow: hidden;
}

.table-custom {
    margin-bottom: 0;
}

.table-custom thead th {
    font-size: 13px;
    color: #6b7280;
    background: #f9fafb;
    border: 1px solid #e5e7eb !important;
    padding: 14px 10px;
}

.table-custom td {
    border: 1px solid #e5e7eb !important;
    padding: 16px 10px;
    vertical-align: middle;
}

.table-custom tbody tr:hover {
    background: #f9fafb;
}

/* STATUS (FIX DI SINI) */
.badge-soft-success {
    background: #d1fae5;
    color: #065f46;
    padding: 7px 14px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
}

.badge-soft-danger {
    background: #fee2e2;
    color: #991b1b;
    padding: 7px 14px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
}

/* ACTION */
.badge-action {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 7px 12px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    border: 1px solid #e5e7eb;
}

.badge-edit {
    background: #e0f2fe;
    color: #0369a1;
}

.badge-delete {
    background: #fee2e2;
    color: #b91c1c;
}

/* HEADER */
.header-box {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 20px;
}

.header-left {
    display: flex;
    flex-direction: column;
    gap: 10px;
}
</style>

<div class="row">
<div class="col-12">

<div class="card shadow-sm border-0">

<div class="card-body">

@if (session('success'))
    <div class="alert alert-success border-0">
        {{ session('success') }}
    </div>
@endif

<div class="header-box mb-3">

    <div class="header-left">
        <h4 class="page-title mb-0">Kelola Data Peserta</h4>

        <a href="{{ route('peserta.create') }}" class="btn-soft text-decoration-none">
            <i class="mdi mdi-plus-circle"></i>
            Tambah Peserta
        </a>
    </div>

    <div class="text-end">
        <small class="text-muted">Total Peserta</small>
        <h3 class="fw-bold text-primary mb-0">
            {{ $pesertas->total() }}
        </h3>
    </div>

</div>

<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text"
               name="search"
               class="form-control"
               placeholder="Cari NIK atau Nama..."
               value="{{ request('search') }}">
        <button class="btn btn-outline-secondary px-4">
            Cari
        </button>
    </div>
</form>

<div class="table-wrap">

<table class="table table-custom text-center align-middle">

<thead>
<tr>
    <th>No</th>
    <th>NIK</th>
    <th>Nama</th>
    <th>Alamat</th>
    <th>No HP</th>
    <th>Email</th>
    <th>No BPJS</th>
    <th>Kelas BPJS</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>

@forelse ($pesertas as $p)

<tr>
    <td>{{ $pesertas->firstItem() + $loop->index }}</td>

    <td>{{ $p->nik }}</td>
    <td class="fw-semibold">{{ $p->nama_peserta }}</td>
    <td>{{ $p->alamat }}</td>
    <td>{{ $p->no_telp }}</td>
    <td>{{ $p->email }}</td>
    <td>{{ $p->no_bpjs }}</td>
    <td>{{ $p->kelas_bpjs }}</td>

    <td>
        @if($p->status == 1)
            <span class="badge-soft-success">Aktif</span>
        @else
            <span class="badge-soft-danger">Tidak Aktif</span>
        @endif
    </td>

    <td>
        <div class="d-flex justify-content-center gap-2">

            <a href="{{ route('peserta.edit', $p->id) }}"
               class="badge-action badge-edit text-decoration-none">
                <i class="mdi mdi-pencil"></i>
                Edit
            </a>

            <form action="{{ route('peserta.destroy', $p->id) }}"
                  method="POST"
                  onsubmit="return confirm('Yakin mau hapus data ini?')">

                @csrf
                @method('GET')

                <button type="submit"
                        class="badge-action badge-delete border-0">
                    <i class="mdi mdi-delete"></i>
                    Hapus
                </button>

            </form>

        </div>
    </td>

</tr>

@empty

<tr>
    <td colspan="10" class="text-muted py-4">
        Tidak ada data peserta
    </td>
</tr>

@endforelse

</tbody>

</table>

</div>

<div class="mt-3 d-flex justify-content-end">
    {{ $pesertas->links('pagination::bootstrap-5') }}
</div>

</div>

</div>

</div>
</div>

@endsection