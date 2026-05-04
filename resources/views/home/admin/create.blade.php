@extends('layouts.master')

@section('content')

<style>
.card {
    border-radius: 12px;
}

/* TITLE */
.page-title {
    font-weight: 600;
    color: #374151;
}

/* INPUT */
.form-control {
    border-radius: 10px;
    border: 1px solid #e5e7eb;
    padding: 10px 12px;
    transition: 0.2s;
}

.form-control:focus {
    border-color: #9ca3af;
    box-shadow: none;
}

/* LABEL */
.form-label {
    font-weight: 500;
    color: #6b7280;
}

/* BUTTON */
.btn-soft {
    background: linear-gradient(90deg, #1f6feb, #20c4b4);
    color: #fff;
    border-radius: 10px;
    padding: 10px 18px;
    border: none;
    transition: 0.2s;
    font-weight: 600;
}

.btn-soft:hover {
    background: linear-gradient(90deg, #1d4ed8, #1aa7b8);
    color: #fff;
}

.btn-outline-soft {
    border: 1px solid #d1d5db;
    color: #6b7280;
    border-radius: 10px;
    padding: 10px 18px;
}

.btn-outline-soft:hover {
    background: #f3f4f6;
}
</style>

<div class="row">
    <div class="col-12">

        <div class="card shadow-sm border-0">

            <div class="card-body p-4">

                {{-- TITLE --}}
                <h4 class="page-title mb-4">Tambah Admin</h4>

                <form action="{{ route('admin.store') }}" method="POST">
                    @csrf

                    {{-- USERNAME --}}
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text"
                               class="form-control"
                               name="username"
                               value="{{ old('username') }}"
                               placeholder="Masukkan username">

                        @error('username')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- EMAIL --}}
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email"
                               class="form-control"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="Masukkan email">

                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- PASSWORD --}}
                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password"
                               class="form-control"
                               name="password"
                               placeholder="Masukkan password">

                        @error('password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- BUTTON --}}
                    <div class="d-flex justify-content-between">

                        <button type="submit" class="btn-soft">
                            Simpan Data
                        </button>

                        <a href="{{ route('admin.index') }}"
                           class="btn-outline-soft text-decoration-none">
                            Kembali
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>
</div>

@endsection