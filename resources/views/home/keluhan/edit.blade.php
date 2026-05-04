@extends('layouts.master')

@section('content')

<style>
.card {
    border-radius: 12px;
}

/* TITLE */
.page-title {
    font-weight: 700;
    color: #374151;
}

/* WRAP FORM */
.form-wrap {
    max-width: 900px;
    margin: auto;
}

/* INPUT STYLE */
.form-control {
    border-radius: 10px;
    padding: 10px 12px;
    border: 1px solid #e5e7eb;
}

.form-control:focus {
    box-shadow: none;
    border-color: #9ca3af;
}

/* LABEL */
.form-label {
    font-weight: 500;
    color: #374151;
}

/* CARD STYLE */
.card {
    border-radius: 12px;
}

/* INFO PESERTA */
.info-box {
    background: #f3f4f6;
    border-radius: 10px;
    padding: 10px 12px;
    color: #374151;
    font-size: 14px;
}

/* BUTTON (SUDAH DIPERBAIKI) */
.btn-soft {
    background: linear-gradient(90deg, #1f6feb, #20c4b4);
    color: #fff;
    border-radius: 10px;
    padding: 9px 14px;
    border: none;
    font-weight: 600;
}

.btn-soft:hover {
    background: linear-gradient(90deg, #1d4ed8, #1aa7b8);
    color: #fff;
}

.btn-outline-soft {
    border: 1px solid #cbd5e1;
    color: #475569;
    background: #fff;
    border-radius: 10px;
    padding: 9px 14px;
    font-weight: 600;
}

.btn-outline-soft:hover {
    background: #f8fafc;
    color: #334155;
}
</style>

<div class="row">
<div class="col-12">

<div class="card shadow-sm border-0">
<div class="card-body">

<div class="form-wrap">

    {{-- TITLE --}}
    <h4 class="page-title mb-4">Edit Data Keluhan</h4>

    <form action="{{ route('keluhan.update', $keluhan->id_keluhan ?? $keluhan->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- PESERTA (READ ONLY) --}}
        <div class="mb-3">
            <label class="form-label">Nama Peserta</label>

            <div class="info-box">
                {{ $keluhan->peserta->nama_peserta ?? '-' }}
            </div>
        </div>

        {{-- JENIS --}}
        <div class="mb-3">
            <label class="form-label">Jenis Keluhan</label>
            <input type="text"
                   name="jenis_keluhan"
                   class="form-control @error('jenis_keluhan') is-invalid @enderror"
                   value="{{ old('jenis_keluhan', $keluhan->jenis_keluhan) }}">

            @error('jenis_keluhan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- DESKRIPSI --}}
        <div class="mb-3">
            <label class="form-label">Deskripsi Keluhan</label>
            <textarea name="deskripsi_keluhan"
                      class="form-control @error('deskripsi_keluhan') is-invalid @enderror"
                      rows="4">{{ old('deskripsi_keluhan', $keluhan->deskripsi_keluhan) }}</textarea>

            @error('deskripsi_keluhan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- STATUS --}}
        <div class="mb-3">
            <label class="form-label d-block">Status Keluhan</label>

            <div class="form-check">
                <input class="form-check-input" type="radio" name="status_keluhan" value="0"
                    {{ old('status_keluhan', $keluhan->status_keluhan) == 0 ? 'checked' : '' }}>
                <label class="form-check-label">Menunggu</label>
            </div>

            <div class="form-check">
                <input class="form-check-input" type="radio" name="status_keluhan" value="1"
                    {{ old('status_keluhan', $keluhan->status_keluhan) == 1 ? 'checked' : '' }}>
                <label class="form-check-label">Diproses</label>
            </div>

            <div class="form-check">
                <input class="form-check-input" type="radio" name="status_keluhan" value="2"
                    {{ old('status_keluhan', $keluhan->status_keluhan) == 2 ? 'checked' : '' }}>
                <label class="form-check-label">Selesai</label>
            </div>

            @error('status_keluhan')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        {{-- BUTTON --}}
        <div class="d-flex justify-content-between mt-4">

            <a href="{{ route('keluhan.index') }}" class="btn btn-outline-soft">
                Kembali
            </a>

            <button type="submit" class="btn btn-soft">
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>

</div>
</div>

</div>
</div>

@endsection