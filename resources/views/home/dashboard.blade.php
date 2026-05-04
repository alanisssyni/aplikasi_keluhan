@extends('layouts.master')

@section('content')

<style>
.card-link {
    text-decoration: none;
    color: inherit;
}

.dashboard-title {
    font-weight: 700;
    color: #1f2d3d;
    margin-bottom: 4px;
}

.dashboard-subtitle {
    color: #6c757d;
    font-size: 14px;
    margin-bottom: 20px;
}

.card-hover {
    transition: all 0.25s ease-in-out;
    cursor: pointer;
    height: 100%;
    border-radius: 18px;
    overflow: hidden;
}

.card-hover:hover {
    transform: translateY(-6px);
    box-shadow: 0 14px 28px rgba(0,0,0,0.12);
}

.stat-card {
    min-height: 165px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    background: #fff;
}

.stat-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 5px;
    background: linear-gradient(90deg, #0d6efd, #20c997);
}

.stat-icon-wrap {
    width: 68px;
    height: 68px;
    border-radius: 18px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 12px;
    background: #f8f9fa;
}

.stat-title {
    font-size: 14px;
    color: #6c757d;
    margin-bottom: 6px;
}

.stat-value {
    font-size: 30px;
    font-weight: 700;
    margin-bottom: 0;
}

.section-card {
    border-radius: 18px;
    overflow: hidden;
}

.section-title {
    font-weight: 700;
    color: #1f2d3d;
    margin-bottom: 0;
}

.insight-box {
    border-radius: 16px;
    padding: 18px;
    background: linear-gradient(135deg, #f8fbff, #f3fffb);
    border: 1px solid #e9ecef;
    height: 100%;
    transition: 0.25s ease-in-out;
}

.insight-box:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 22px rgba(0,0,0,0.06);
}

.insight-label {
    font-size: 13px;
    color: #6c757d;
    margin-bottom: 8px;
    display: block;
}

.insight-value {
    font-size: 24px;
    font-weight: 700;
    margin: 0;
}

.table-modern {
    margin-bottom: 0;
}

.table-modern thead th {
    border: none;
    background: #f8f9fa;
    color: #495057;
    font-weight: 600;
    font-size: 14px;
}

.table-modern tbody tr {
    transition: 0.2s ease-in-out;
}

.table-modern tbody tr:hover {
    background: #f9fcff;
}

.table-modern td,
.table-modern th {
    vertical-align: middle;
    padding: 14px 12px;
}

.badge-status {
    font-size: 12px;
    padding: 7px 12px;
    border-radius: 30px;
    font-weight: 600;
}

.btn-modern {
    border-radius: 10px;
    padding: 6px 14px;
    font-weight: 600;
}

.chart-card {
    border-radius: 18px;
}

.chart-wrap {
    padding-top: 8px;
}

@media (max-width: 768px) {
    .stat-card {
        min-height: 145px;
    }

    .stat-value {
        font-size: 24px;
    }

    .insight-value {
        font-size: 20px;
    }
}
</style>

@php
    $keluhanRoute = route('keluhan.index');
@endphp

<div class="mb-4">
    <h3 class="dashboard-title">Dashboard Keluhan Peserta BPJS Kesehatan</h3>
    <div class="dashboard-subtitle">
        Ringkasan data peserta, keluhan, insight, dan grafik pengelolaan keluhan.
    </div>
</div>

{{-- ========================= --}}
{{-- STAT CARDS --}}
{{-- ========================= --}}
<div class="row g-3">

    <div class="col-lg col-md-4 col-sm-6">
        <a href="{{ route('peserta.index') }}" class="card-link">
            <div class="card shadow-sm border-0 card-hover stat-card">
                <div class="card-body text-center">
                    <div class="stat-icon-wrap">
                        <i class="mdi mdi-account text-secondary" style="font-size: 34px;"></i>
                    </div>
                    <div class="stat-title">Peserta</div>
                    <h3 class="stat-value text-secondary">{{ $totalPeserta }}</h3>
                </div>
            </div>
        </a>
    </div>

    <div class="col-lg col-md-4 col-sm-6">
        <a href="{{ $keluhanRoute }}" class="card-link">
            <div class="card shadow-sm border-0 card-hover stat-card">
                <div class="card-body text-center">
                    <div class="stat-icon-wrap">
                        <i class="mdi mdi-database text-primary" style="font-size: 34px;"></i>
                    </div>
                    <div class="stat-title">Keluhan</div>
                    <h3 class="stat-value text-primary">{{ $totalKeluhan }}</h3>
                </div>
            </div>
        </a>
    </div>

    <div class="col-lg col-md-4 col-sm-6">
        <a href="{{ $keluhanRoute }}" class="card-link">
            <div class="card shadow-sm border-0 card-hover stat-card">
                <div class="card-body text-center">
                    <div class="stat-icon-wrap">
                        <i class="mdi mdi-clock-outline text-warning" style="font-size: 34px;"></i>
                    </div>
                    <div class="stat-title">Menunggu</div>
                    <h3 class="stat-value text-warning">{{ $menunggu }}</h3>
                </div>
            </div>
        </a>
    </div>

    <div class="col-lg col-md-6 col-sm-6">
        <a href="{{ $keluhanRoute }}" class="card-link">
            <div class="card shadow-sm border-0 card-hover stat-card">
                <div class="card-body text-center">
                    <div class="stat-icon-wrap">
                        <i class="mdi mdi-progress-check text-info" style="font-size: 34px;"></i>
                    </div>
                    <div class="stat-title">Diproses</div>
                    <h3 class="stat-value text-info">{{ $diproses }}</h3>
                </div>
            </div>
        </a>
    </div>

    <div class="col-lg col-md-6 col-sm-6">
        <a href="{{ $keluhanRoute }}" class="card-link">
            <div class="card shadow-sm border-0 card-hover stat-card">
                <div class="card-body text-center">
                    <div class="stat-icon-wrap">
                        <i class="mdi mdi-check-circle text-success" style="font-size: 34px;"></i>
                    </div>
                    <div class="stat-title">Selesai</div>
                    <h3 class="stat-value text-success">{{ $selesai }}</h3>
                </div>
            </div>
        </a>
    </div>

</div>

{{-- ========================= --}}
{{-- INSIGHT --}}
{{-- ========================= --}}
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow-sm border-0 section-card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="section-title">📊 Insight Analitik</h5>
                </div>

                <div class="row g-3">
                    <div class="col-md-6 col-sm-12">
                        <div class="insight-box">
                            <span class="insight-label">Keluhan Terbanyak Bulan Ini</span>
                            <h4 class="insight-value text-primary">
                                {{ $insightBulan ?? 'Tidak ada data' }}
                            </h4>
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-12">
                        <div class="insight-box">
                            <span class="insight-label">Status Dominan</span>
                            <h4 class="insight-value text-success">
                                {{ $insightStatus ?? 'Tidak ada data' }}
                            </h4>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

{{-- ========================= --}}
{{-- TABLE --}}
{{-- ========================= --}}
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow-sm border-0 section-card">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <h5 class="section-title">📋 Keluhan Terbaru</h5>
                    <a href="{{ $keluhanRoute }}" class="btn btn-sm btn-outline-primary btn-modern">
                        Lihat Semua
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover text-center align-middle table-modern">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Peserta</th>
                                <th>Jenis</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($keluhanTerbaru as $k)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ optional($k->peserta)->nama_peserta ?? 'Tidak diketahui' }}</td>
                                <td>{{ $k->jenis_keluhan }}</td>

                                <td>
                                    @php
                                        $statusMap = [
                                            0 => ['Menunggu', 'bg-warning text-dark'],
                                            1 => ['Diproses', 'bg-info text-dark'],
                                            2 => ['Selesai', 'bg-success'],
                                        ];
                                        [$label, $class] = $statusMap[$k->status_keluhan] ?? ['Unknown', 'bg-secondary'];
                                    @endphp

                                    <span class="badge {{ $class }} badge-status">
                                        {{ $label }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-muted py-4">
                                    Belum ada data keluhan
                                </td>
                            </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

{{-- ========================= --}}
{{-- CHART --}}
{{-- ========================= --}}
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow-sm border-0 chart-card">
            <div class="card-body">
                <h5 class="section-title mb-3">📈 Grafik Keluhan</h5>

                <div class="chart-wrap">
                    @if(!empty($chartBulanLabel))
                        <canvas id="keluhanChart"></canvas>
                    @else
                        <p class="text-muted text-center mb-0">Belum ada data grafik</p>
                    @endif
                </div>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

@if(!empty($chartBulanLabel))
<script>
document.addEventListener("DOMContentLoaded", function () {
    new Chart(document.getElementById('keluhanChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartBulanLabel) !!},
            datasets: [{
                label: 'Keluhan per Bulan',
                data: {!! json_encode($chartBulanData) !!},
                backgroundColor: [
                    'rgba(13, 110, 253, 0.70)',
                    'rgba(32, 201, 151, 0.70)',
                    'rgba(255, 193, 7, 0.70)',
                    'rgba(23, 162, 184, 0.70)',
                    'rgba(40, 167, 69, 0.70)',
                    'rgba(111, 66, 193, 0.70)',
                    'rgba(220, 53, 69, 0.70)',
                    'rgba(253, 126, 20, 0.70)',
                    'rgba(108, 117, 125, 0.70)',
                    'rgba(0, 123, 255, 0.70)',
                    'rgba(32, 201, 151, 0.55)',
                    'rgba(255, 193, 7, 0.55)'
                ],
                borderRadius: 8,
                borderSkipped: false
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    labels: {
                        font: {
                            size: 13
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 },
                    grid: {
                        color: 'rgba(0,0,0,0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
});
</script>
@endif

@endsection