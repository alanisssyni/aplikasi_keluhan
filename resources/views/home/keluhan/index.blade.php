@extends('layouts.master')

@section('content')

<style>
    .keluhan-page .card {
        border-radius: 20px;
        border: 1px solid rgba(0, 0, 0, 0.04);
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        background: #ffffff;
    }

    .keluhan-page .page-title {
        font-weight: 700;
        color: #1f2937;
        font-size: 32px;
        margin-bottom: 6px;
    }

    .keluhan-page .page-subtitle {
        color: #6b7280;
        font-size: 16px;
        margin-bottom: 0;
    }

    .keluhan-page .header-box {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
        margin-bottom: 18px;
    }

    .keluhan-page .header-left {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .keluhan-page .stat-box {
        min-width: 140px;
        text-align: right;
        background: linear-gradient(180deg, #f8fbff, #f3fffd);
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 14px 16px;
    }

    .keluhan-page .stat-box small {
        display: block;
        color: #94a3b8;
        font-size: 12px;
        margin-bottom: 4px;
    }

    .keluhan-page .stat-box h3 {
        margin: 0;
        font-size: 30px;
        font-weight: 800;
        color: #4f46e5;
    }

    .keluhan-page .btn-soft {
        background: linear-gradient(90deg, #1f6feb, #20c4b4);
        color: #fff;
        border-radius: 12px;
        padding: 10px 16px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: none;
        font-weight: 600;
        box-shadow: 0 8px 18px rgba(31, 111, 235, 0.18);
        transition: all 0.25s ease;
    }

    .keluhan-page .btn-soft:hover {
        background: linear-gradient(90deg, #1d4ed8, #1aa7b8);
        color: #fff;
        transform: translateY(-1px);
    }

    .keluhan-page .form-control,
    .keluhan-page .form-control-sm {
        border-radius: 10px;
        border: 1px solid #d1d5db;
        padding: 10px 12px;
    }

    .keluhan-page .form-control:focus,
    .keluhan-page .form-control-sm:focus {
        box-shadow: 0 0 0 4px rgba(96, 165, 250, 0.12);
        border-color: #60a5fa;
    }

    .keluhan-page .btn-outline-secondary {
        border-radius: 10px;
        border: 1px solid #d1d5db;
        color: #6b7280;
        font-weight: 600;
    }

    .keluhan-page .btn-outline-secondary:hover {
        background: #f3f4f6;
        color: #374151;
    }

    .keluhan-page .table-wrap {
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        overflow-x: auto;
        background: #fff;
    }

    .keluhan-page .table {
        margin-bottom: 0;
    }

    .keluhan-page .table thead th {
        font-size: 13px;
        font-weight: 700;
        color: #64748b;
        background: #f8fafc;
        border: 1px solid #e5e7eb !important;
        padding: 14px 10px;
        white-space: nowrap;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .keluhan-page .table td {
        border: 1px solid #e5e7eb !important;
        padding: 14px 10px;
        vertical-align: middle;
        color: #475569;
    }

    .keluhan-page .table tbody tr:hover td {
        background: #f8fbff;
    }

    .keluhan-page .text-nowrap {
        white-space: nowrap;
    }

    .keluhan-page .desc-wrap {
        white-space: normal;
        word-wrap: break-word;
        word-break: break-word;
        text-align: left;
        max-width: 320px;
        line-height: 1.5;
        color: #334155;
    }

    .keluhan-page .link-clean {
        text-decoration: none;
        color: #374151;
        font-weight: 600;
    }

    .keluhan-page .link-clean:hover {
        color: #111827;
    }

    .badge-soft-success {
        background: #d1fae5;
        color: #065f46;
        padding: 7px 14px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
    }

    .badge-soft-warning {
        background: #fef3c7;
        color: #92400e;
        padding: 7px 14px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
    }

    .badge-soft-info {
        background: #dbeafe;
        color: #1e40af;
        padding: 7px 14px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
    }

    .keluhan-page .status-form {
        margin: 0;
    }

    .keluhan-page .status-btn {
        border: none;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .keluhan-page .status-btn:hover {
        transform: scale(1.04);
        opacity: 0.95;
    }

    .keluhan-page .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 10px;
        font-size: 14px;
        border: 1px solid transparent;
        transition: all 0.2s ease;
        text-decoration: none;
    }

    .keluhan-page .btn-edit {
        background: #e0f2fe;
        color: #0369a1;
        border-color: #bae6fd;
    }

    .keluhan-page .btn-delete {
        background: #fee2e2;
        color: #b91c1c;
        border-color: #fecaca;
    }

    .keluhan-page .btn-detail {
        background: #f3f4f6;
        color: #374151;
        border-color: #e5e7eb;
    }

    .keluhan-page .btn-edit:hover,
    .keluhan-page .btn-delete:hover,
    .keluhan-page .btn-detail:hover {
        transform: translateY(-1px);
    }

    .keluhan-page .bottom-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-top: 16px;
        flex-wrap: wrap;
    }

    /* FIX CETAK BIAR COMPACT */
.keluhan-page .print-form input {
    width: 130px;
    height: 34px;
    font-size: 13px;
    padding: 4px 8px;
}

.keluhan-page .print-form span {
    font-size: 13px;
    margin: 0 4px;
}

.keluhan-page .print-form button {
    height: 34px;
    padding: 0 12px;
    font-size: 13px;
}

    @media (max-width: 767.98px) {
        .keluhan-page .header-box {
            flex-direction: column;
            align-items: stretch;
        }

        .keluhan-page .stat-box {
            text-align: left;
            min-width: auto;
        }

        .keluhan-page .page-title {
            font-size: 26px;
        }
        /* FIX AKSI AGAR SEJAJAR */
.keluhan-page td .d-flex form {
    margin: 0;
    display: inline-flex;
    align-items: center;
}
    }
</style>

<div class="keluhan-page">
    <div class="mb-4">
        <h2 class="page-title">Kelola Data Keluhan</h2>
        <p class="page-subtitle">Daftar laporan keluhan peserta BPJS Kesehatan</p>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            {{-- HEADER --}}
            <div class="header-box">
                <div class="header-left">
                    <a href="{{ route('keluhan.create') }}" class="btn-soft text-decoration-none">
                        <i class="mdi mdi-plus-circle"></i>
                        Tambah Keluhan
                    </a>
                </div>

                <div class="stat-box">
                    <small>Total Keluhan</small>
                    <h3>{{ $keluhans->total() }}</h3>
                </div>
            </div>

            {{-- SEARCH --}}
            <form method="GET" class="mb-3">
                <div class="input-group">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari Jenis, Deskripsi, atau Nama Peserta..."
                           value="{{ request('search') }}">
                    <button class="btn btn-outline-secondary px-4">Cari</button>
                </div>
            </form>

            {{-- TABLE --}}
            <div class="table-wrap">
                <table class="table table-hover text-center align-middle w-100">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Peserta</th>
                            <th>Jenis Keluhan</th>
                            <th class="text-nowrap">Tanggal</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse ($keluhans as $k)
                        <tr>

                            <td>{{ $keluhans->firstItem() + $loop->index }}</td>

                            <td class="text-start">
                                <a href="{{ route('peserta.keluhan', $k->peserta->id) }}"
                                   class="link-clean">
                                    {{ $k->peserta->nama_peserta }}
                                </a>
                            </td>

                            <td>{{ $k->jenis_keluhan }}</td>

                            <td class="text-nowrap">
                                {{ $k->tanggal_keluhan?->format('d-m-Y') }}
                            </td>

                            <td class="desc-wrap">
                                {{ $k->deskripsi_keluhan }}
                            </td>

                            {{-- STATUS (fungsi tetap, tampilan diselaraskan) --}}
                            <td>
                                <form action="{{ route('keluhan.updateStatus', $k->id_keluhan) }}"
                                      method="POST"
                                      class="status-form">
                                    @csrf
                                    @method('PUT')

                                    @if($k->status_keluhan == 0)
                                        <input type="hidden" name="status_keluhan" value="1">
                                        <button type="submit" class="badge-soft-warning status-btn">
                                            Menunggu
                                        </button>
                                    @elseif($k->status_keluhan == 1)
                                        <input type="hidden" name="status_keluhan" value="2">
                                        <button type="submit" class="badge-soft-info status-btn">
                                            Diproses
                                        </button>
                                    @else
                                        <input type="hidden" name="status_keluhan" value="0">
                                        <button type="submit" class="badge-soft-success status-btn">
                                            Selesai
                                        </button>
                                    @endif
                                </form>
                            </td>

                            {{-- AKSI --}}
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('keluhan.show', $k->id_keluhan) }}"
                                       class="btn-action btn-detail">
                                        <i class="mdi mdi-eye"></i>
                                    </a>

                                    <a href="{{ route('keluhan.edit', $k->id_keluhan) }}"
                                       class="btn-action btn-edit">
                                        <i class="mdi mdi-pencil"></i>
                                    </a>

                                    <form action="{{ route('keluhan.destroy', $k->id_keluhan) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin mau hapus keluhan ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-action btn-delete border-0">
                                            <i class="mdi mdi-delete"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-muted py-4">
                                Tidak ada data keluhan
                            </td>
                        </tr>
                    @endforelse

                    </tbody>

                </table>
            </div>

            {{-- BOTTOM --}}
            <div class="bottom-bar">
                <form action="{{ route('keluhan.cetak') }}"
      method="GET"
      target="_blank"
      class="print-form d-flex align-items-center gap-2">

    <input type="date" name="dari" class="form-control form-control-sm">

    <span>s/d</span>

    <input type="date" name="sampai" class="form-control form-control-sm">

    <button class="btn btn-success btn-sm">
        <i class="mdi mdi-printer"></i>
    </button>
</form>

                <div>
                    {{ $keluhans->links() }}
                </div>
            </div>

        </div>
    </div>
</div>

@endsection