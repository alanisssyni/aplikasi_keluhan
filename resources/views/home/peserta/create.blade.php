@extends('layouts.master') 

@section('content')

<style>
.card {
    border-radius: 12px;
}

/* TITLE */
.form-title {
    font-weight: 700;
    color: #374151;
}

/* INPUT */
.form-control {
    border-radius: 10px;
    padding: 10px 12px;
}

/* LABEL */
.form-label {
    font-weight: 600;
    color: #4b5563;
}

/* ERROR BOX */
.alert-danger {
    border: none;
    border-radius: 10px;
}

/* RADIO */
.form-check-label {
    margin-left: 4px;
    color: #374151;
}

/* BUTTON */
.btn-soft {
    border-radius: 10px;
    padding: 9px 16px;
}

.btn-primary-soft {
    background: linear-gradient(90deg, #1f6feb, #20c4b4);
    color: #fff;
    border-radius: 10px;
    padding: 10px 18px;
    border: none;
    font-weight: 600;
}

.btn-primary-soft:hover {
    background: linear-gradient(90deg, #1d4ed8, #1aa7b8);
    color: #fff;
}

.btn-outline-soft {
    border-radius: 10px;
    padding: 10px 18px;
}
</style>

<div class="row">
    <div class="col-12">

        <div class="card shadow-sm border-0">

            <div class="card-body">

                {{-- TITLE --}}
                <h4 class="form-title mb-4">Tambah Data Peserta</h4>

                {{-- ERROR --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('peserta.store') }}" method="POST">
                    @csrf

                    {{-- NIK --}}
                    <div class="mb-3">
                        <label class="form-label">NIK</label>
                        <input type="text" name="nik" class="form-control"
                               value="{{ old('nik') }}"
                               placeholder="Masukkan NIK">
                    </div>

                    {{-- NAMA --}}
                    <div class="mb-3">
                        <label class="form-label">Nama Peserta</label>
                        <input type="text" name="nama_peserta" class="form-control"
                               value="{{ old('nama_peserta') }}"
                               placeholder="Masukkan nama peserta">
                    </div>

                    {{-- ALAMAT --}}
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control"
                                  rows="3"
                                  placeholder="Masukkan alamat">{{ old('alamat') }}</textarea>
                    </div>

                    {{-- NO HP --}}
                    <div class="mb-3">
                        <label class="form-label">No HP</label>
                        <input type="text" name="no_telp"
                               class="form-control @error('no_telp') is-invalid @enderror"
                               value="{{ old('no_telp') }}"
                               placeholder="Masukkan nomor HP">

                        @error('no_telp')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- EMAIL --}}
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email') }}"
                               placeholder="Masukkan email">
                    </div>

                    {{-- NO BPJS --}}
                        <div class="mb-3">
                            <label class="form-label">No BPJS</label>
                            <input type="text" name="no_bpjs"
                                class="form-control @error('no_bpjs') is-invalid @enderror"
                                value="{{ old('no_bpjs') }}"
                                placeholder="Masukkan 13 digit nomor BPJS"
                                maxlength="13"
                                pattern="[0-9]{13}"
                                inputmode="numeric"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                title="No BPJS harus 13 angka">

                            @error('no_bpjs')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                    {{-- KELAS BPJS --}}
                    <div class="mb-3">
                        <label class="form-label d-block">Kelas BPJS</label>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="kelas_bpjs" value="1"
                                {{ old('kelas_bpjs', 1) == 1 ? 'checked' : '' }}>
                            <label class="form-check-label">Kelas 1</label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="kelas_bpjs" value="2"
                                {{ old('kelas_bpjs') == 2 ? 'checked' : '' }}>
                            <label class="form-check-label">Kelas 2</label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="kelas_bpjs" value="3"
                                {{ old('kelas_bpjs') == 3 ? 'checked' : '' }}>
                            <label class="form-check-label">Kelas 3</label>
                        </div>
                    </div>

                    {{-- STATUS --}}
                    <div class="mb-3">
                        <label class="form-label d-block">Status Peserta</label>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" value="1"
                                {{ old('status', 1) == 1 ? 'checked' : '' }}>
                            <label class="form-check-label">Aktif</label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" value="0"
                                {{ old('status') == 0 ? 'checked' : '' }}>
                            <label class="form-check-label">Tidak Aktif</label>
                        </div>
                    </div>

                    {{-- BUTTON --}}
                    <div class="d-flex justify-content-between mt-4">

                        <a href="{{ route('peserta.index') }}"
                           class="btn btn-outline-secondary btn-outline-soft">
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-primary-soft">
                            Simpan Data
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>
</div>

@endsection