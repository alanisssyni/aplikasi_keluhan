@extends('layouts.master')

@section('content')

<style>
    .detail-page .card {
        border-radius: 20px;
        border: 1px solid rgba(0, 0, 0, 0.04);
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        background: #ffffff;
    }

    .detail-page .page-title {
        font-weight: 700;
        color: #1f2937;
        font-size: 32px;
        margin-bottom: 0;
    }

    .detail-page .section-title {
        color: #64748b;
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        margin-bottom: 14px;
    }

    .detail-page .info-label {
        font-size: 12px;
        color: #6b7280;
        margin-bottom: 6px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .detail-page .info-value {
        font-weight: 600;
        color: #111827;
        font-size: 15px;
    }

    .detail-page .info-box {
        padding: 14px 16px;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        background: linear-gradient(180deg, #ffffff, #fbfdff);
        height: 100%;
    }

    .detail-page .desc-box {
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        padding: 14px;
        border-radius: 12px;
        white-space: pre-line;
        color: #334155;
        line-height: 1.6;
    }

    .detail-page hr {
        border-top: 1px solid #e5e7eb;
    }

    /* BADGE STATUS */
    .badge-soft-success {
        background: #d1fae5;
        color: #065f46;
        padding: 7px 14px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        display: inline-block;
    }

    .badge-soft-warning {
        background: #fef3c7;
        color: #92400e;
        padding: 7px 14px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        display: inline-block;
    }

    .badge-soft-info {
        background: #dbeafe;
        color: #1e40af;
        padding: 7px 14px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        display: inline-block;
    }

    /* BACK BUTTON */
    .btn-back {
        background: linear-gradient(90deg, #1f6feb, #20c4b4);
        color: #fff;
        border-radius: 12px;
        padding: 9px 16px;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 8px 18px rgba(31, 111, 235, 0.18);
        transition: all 0.25s ease;
    }

    .btn-back:hover {
        background: linear-gradient(90deg, #1d4ed8, #1aa7b8);
        color: #fff;
        transform: translateY(-1px);
    }

    @media (max-width: 767.98px) {
        .detail-page .page-title {
            font-size: 26px;
        }
    }
</style>

<div class="detail-page">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            {{-- HEADER --}}
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <h4 class="page-title">Detail Keluhan</h4>

                <a href="{{ route('keluhan.index') }}" class="btn-back">
                    <i class="mdi mdi-arrow-left"></i>
                    Kembali
                </a>
            </div>

            {{-- GRID UTAMA --}}
            <div class="row g-3">

                {{-- PESERTA --}}
                <div class="col-md-4">
                    <div class="info-box">
                        <div class="info-label">Nama Peserta</div>
                        <div class="info-value">{{ $keluhan->peserta->nama_peserta ?? '-' }}</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-box">
                        <div class="info-label">Jenis Keluhan</div>
                        <div class="info-value">{{ $keluhan->jenis_keluhan }}</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-box">
                        <div class="info-label">Tanggal</div>
                        <div class="info-value">
                            {{ $keluhan->tanggal_keluhan?->format('d-m-Y') }}
                        </div>
                    </div>
                </div>

                {{-- STATUS --}}
                <div class="col-md-12">
                    <div class="info-box">
                        <div class="info-label">Status</div>

                        <span class="
                            @if($keluhan->status_keluhan == 0) badge-soft-warning
                            @elseif($keluhan->status_keluhan == 1) badge-soft-info
                            @else badge-soft-success
                            @endif
                        ">
                            {{ $keluhan->status_text }}
                        </span>
                    </div>
                </div>

                {{-- DESKRIPSI --}}
                <div class="col-md-12">
                    <div class="info-box">
                        <div class="info-label">Deskripsi Keluhan</div>
                        <div class="desc-box">
                            {{ $keluhan->deskripsi_keluhan }}
                        </div>
                    </div>
                </div>

            </div>

            <hr class="my-4">

            {{-- INFO PESERTA --}}
            <h6 class="section-title">Info Peserta</h6>

            <div class="row g-3">

                <div class="col-md-4">
                    <div class="info-box">
                        <div class="info-label">NIK</div>
                        <div class="info-value">{{ $keluhan->peserta->nik ?? '-' }}</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-box">
                        <div class="info-label">Email</div>
                        <div class="info-value">{{ $keluhan->peserta->email ?? '-' }}</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-box">
                        <div class="info-label">No Telepon</div>
                        <div class="info-value">{{ $keluhan->peserta->no_telp ?? '-' }}</div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>

@endsection