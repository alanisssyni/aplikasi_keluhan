@extends('layouts.master')

@section('content')

<style>
    .admin-page .card {
        border-radius: 20px;
        border: 1px solid rgba(0, 0, 0, 0.04);
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        background: #ffffff;
    }

    .admin-page .page-title {
        font-weight: 700;
        color: #1f2937;
        letter-spacing: 0.2px;
        font-size: 32px;
        margin-bottom: 6px;
    }

    .admin-page .page-subtitle {
        color: #6b7280;
        font-size: 16px;
        margin-bottom: 0;
    }

    .admin-page .section-title {
        font-weight: 700;
        color: #24324a;
        letter-spacing: 0.2px;
        margin-bottom: 0;
    }

    .admin-page .btn-soft {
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

    .admin-page .btn-soft:hover {
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 12px 22px rgba(31, 111, 235, 0.22);
    }

    .admin-page .table-wrap {
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        overflow: hidden;
        background: #fff;
    }

    .admin-page .table-custom {
        margin-bottom: 0;
    }

    .admin-page .table-custom thead th {
        font-size: 13px;
        font-weight: 700;
        color: #64748b;
        background: #f8fafc;
        border: 1px solid #e5e7eb !important;
        padding: 15px 12px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .admin-page .table-custom td {
        border: 1px solid #e5e7eb !important;
        padding: 16px 12px;
        vertical-align: middle;
        color: #475569;
        background: #fff;
    }

    .admin-page .table-custom tbody tr:hover td {
        background: #f8fbff;
    }

    .admin-page .header-box {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
        margin-bottom: 18px;
    }

    .admin-page .header-left {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .admin-page .stat-box {
        min-width: 140px;
        text-align: right;
        background: linear-gradient(180deg, #f8fbff, #f3fffd);
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 14px 16px;
    }

    .admin-page .stat-box small {
        display: block;
        color: #94a3b8;
        font-size: 12px;
        margin-bottom: 4px;
    }

    .admin-page .stat-box h3 {
        margin: 0;
        font-size: 30px;
        font-weight: 800;
        color: #4f46e5;
    }

    .admin-page .badge-action {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 13px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        border: 1px solid transparent;
        transition: all 0.2s ease;
    }

    .admin-page .badge-edit {
        background: #e0f2fe;
        color: #0369a1;
        border-color: #bae6fd;
    }

    .admin-page .badge-edit:hover {
        background: #d0ecfc;
        color: #075985;
    }

    .admin-page .badge-delete {
        background: #fee2e2;
        color: #b91c1c;
        border-color: #fecaca;
    }

    .admin-page .badge-delete:hover {
        background: #fdd5d5;
        color: #991b1b;
    }

    .admin-page .badge-action i {
        font-size: 14px;
    }

    .admin-page .alert {
        border-radius: 12px;
    }

    @media (max-width: 767.98px) {
        .admin-page .header-box {
            flex-direction: column;
            align-items: stretch;
        }

        .admin-page .stat-box {
            text-align: left;
            min-width: auto;
        }

        .admin-page .page-title {
            font-size: 26px;
        }
    }
</style>

<div class="admin-page">
    <div class="mb-4">
        <h2 class="page-title">Kelola Data Admin</h2>
        <p class="page-subtitle">Daftar akun admin yang dapat mengakses sistem keluhan peserta.</p>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    @if (session('success'))
                        <div class="alert alert-success border-0">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="header-box">
                        <div class="header-left">
                            <h4 class="section-title">Data Admin</h4>

                            <a href="{{ route('admin.create') }}" class="btn-soft text-decoration-none">
                                <i class="mdi mdi-plus-circle"></i>
                                Tambah Admin
                            </a>
                        </div>

                        <div class="stat-box">
                            <small>Total Admin</small>
                            <h3>{{ $admins->count() }}</h3>
                        </div>
                    </div>

                    <div class="table-wrap">
                        <table class="table table-custom text-center align-middle">
                            <thead>
                                <tr>
                                    <th width="80">No</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th width="240">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($admins as $a)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="fw-semibold">{{ $a->username }}</td>
                                        <td>{{ $a->email }}</td>
                                        <td>
                                            <div class="d-flex justify-content-center gap-2 flex-wrap">
                                                <a href="{{ route('admin.edit', $a->id) }}"
                                                   class="badge-action badge-edit text-decoration-none">
                                                    <i class="mdi mdi-pencil"></i>
                                                    Edit
                                                </a>

                                                <form action="{{ route('admin.destroy', $a->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin mau hapus data ini?')">
                                                    @csrf
                                                    @method('GET')

                                                    <button type="submit" class="badge-action badge-delete border-0">
                                                        <i class="mdi mdi-delete"></i>
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-muted py-4">
                                            Tidak ada data admin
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
</div>

@endsection