@extends('layouts.master')

@section('content')

<style>
.card {
    border-radius: 12px;
}

.page-title {
    font-weight: 700;
    color: #374151;
}

.form-wrap {
    max-width: 900px;
    margin: auto;
}

.form-control, .form-select, textarea {
    border-radius: 10px;
    padding: 10px 12px;
    border: 1px solid #e5e7eb;
}

.form-label {
    font-weight: 500;
    color: #374151;
}

.btn-action {
    padding: 10px 18px;
    border-radius: 10px;
}

.btn-theme {
    background: linear-gradient(90deg, #1f6feb, #20c4b4);
    color: #fff;
    border: none;
    font-weight: 600;
}

.btn-theme:hover {
    background: linear-gradient(90deg, #1d4ed8, #1aa7b8);
    color: #fff;
}

.btn-outline-theme {
    border: 1px solid #cbd5e1;
    color: #475569;
    background: #fff;
    font-weight: 600;
}

.btn-outline-theme:hover {
    background: #f8fafc;
    color: #334155;
}

.info-box {
    background: #f3f4f6;
    padding: 10px 12px;
    border-radius: 10px;
    font-size: 13px;
}
</style>

<div class="card shadow-sm border-0">
<div class="card-body">

<div class="form-wrap">

    <h4 class="page-title mb-4">Tambah Data Keluhan</h4>

    @if ($errors->any())
        <div class="alert alert-danger border-0">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('keluhan.store') }}" method="POST">
        @csrf

        {{-- PESERTA --}}
        <div class="mb-3">
            <label class="form-label">Nama Peserta</label>

            <select name="id_peserta" class="form-select" required>
                <option value="">-- Pilih Peserta --</option>

                @foreach($pesertas as $p)
                    <option value="{{ $p->id }}"
                        {{ old('id_peserta') == $p->id ? 'selected' : '' }}>
                        {{ $p->nama_peserta }} - {{ $p->nik }}
                    </option>
                @endforeach

            </select>
        </div>

        {{-- TANGGAL --}}
        <div class="mb-3">
            <label class="form-label">Tanggal Keluhan</label>
            <input type="date"
                   name="tanggal_keluhan"
                   class="form-control"
                   value="{{ old('tanggal_keluhan', date('Y-m-d')) }}"
                   required>
        </div>

        {{-- JENIS --}}
        <div class="mb-3">
            <label class="form-label">Jenis Keluhan</label>
            <input type="text"
                   name="jenis_keluhan"
                   class="form-control"
                   placeholder="Contoh: Jaringan, Aplikasi, Layanan"
                   value="{{ old('jenis_keluhan') }}"
                   required>
        </div>

        {{-- DESKRIPSI --}}
        <div class="mb-3">
            <label class="form-label">Deskripsi Keluhan</label>
            <textarea name="deskripsi_keluhan"
                      class="form-control"
                      rows="4"
                      placeholder="Jelaskan keluhan secara detail"
                      required>{{ old('deskripsi_keluhan') }}</textarea>
        </div>

        {{-- INFO --}}
        <div class="info-box mb-4">
            Status awal otomatis: <b>Menunggu</b>
        </div>

        {{-- BUTTON --}}
        <div class="d-flex justify-content-between">

            <a href="{{ route('keluhan.index') }}"
               class="btn btn-outline-theme btn-action">
                Kembali
            </a>

            <button type="submit"
                    class="btn btn-theme btn-action">
                Simpan Keluhan
            </button>

        </div>

    </form>

</div>

</div>
</div>

@endsection