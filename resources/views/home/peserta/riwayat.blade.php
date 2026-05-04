@extends('layouts.master')

@section('content')

<style>
    .riwayat-page .card {
        border-radius: 20px;
        border: 1px solid rgba(0, 0, 0, 0.04);
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        background: #ffffff;
    }

    .riwayat-page .page-title {
        font-weight: 700;
        color: #1f2937;
        font-size: 30px;
        margin-bottom: 0;
    }

    .riwayat-page .page-subtitle {
        color: #6b7280;
        font-size: 15px;
        margin-top: 6px;
    }

    .riwayat-page .table-wrap {
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        overflow-x: auto;
        background: #fff;
    }

    .riwayat-page .table thead th {
        font-size: 13px;
        font-weight: 700;
        color: #64748b;
        background: #f8fafc;
        border: 1px solid #e5e7eb !important;
        padding: 14px 10px;
    }

    .riwayat-page .table td {
        border: 1px solid #e5e7eb !important;
        padding: 14px 10px;
        vertical-align: middle;
        color: #475569;
    }

    .riwayat-page .table tbody tr:hover td {
        background: #f8fbff;
    }

    /* STATUS */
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

    /* BUTTON BACK */
    .btn-back {
        background: linear-gradient(90deg, #1f6feb, #20c4b4);
        color: #fff;
        border-radius: 12px;
        padding: 9px 16px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
        box-shadow: 0 8px 18px rgba(31, 111, 235, 0.18);
        transition: 0.25s;
    }

    .btn-back:hover {
        background: linear-gradient(90deg, #1d4ed8, #1aa7b8);
        color: #fff;
        transform: translateY(-1px);
    }

    /* TEXT */
    .text-nowrap {
        white-space: nowrap;
    }

    .desc-wrap {
        white-space: normal;
        word-wrap: break-word;
        text-align: left;
        max-width: 380px;
        line-height: 1.6;
        color: #334155;
    }
</style>

<div class="riwayat-page">

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            {{-- HEADER --}}
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

                <div>
                    <h4 class="page-title">
                        Riwayat Keluhan
                    </h4>
                    <p class="page-subtitle">
                        {{ $peserta->nama_peserta }}
                    </p>
                </div>

                <a href="{{ route('keluhan.index') }}" class="btn-back">
                    ← Kembali
                </a>

            </div>

            {{-- TABLE --}}
            <div class="table-wrap">

                <table class="table text-center align-middle w-100">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th class="text-nowrap">Jenis</th>
                            <th>Deskripsi</th>
                            <th class="text-nowrap">Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($peserta->keluhan as $k)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td class="text-nowrap">
                            {{ $k->jenis_keluhan }}
                        </td>

                        <td class="desc-wrap">
                            {{ $k->deskripsi_keluhan }}
                        </td>

                        <td class="text-nowrap">
                            {{ $k->tanggal_keluhan?->format('d-m-Y') }}
                        </td>

                        <td>
                            <span class="
                                @if($k->status_keluhan == 0) badge-soft-warning
                                @elseif($k->status_keluhan == 1) badge-soft-info
                                @else badge-soft-success
                                @endif
                            ">
                                {{ $k->status_text }}
                            </span>
                        </td>

                    </tr>

                    @empty
                    <tr>
                        <td colspan="5" class="text-muted py-4">
                            Tidak ada keluhan
                        </td>
                    </tr>
                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

@endsection