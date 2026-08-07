@extends('layouts.admin')

@section('title', 'Tambah Ekstrakurikuler')
@section('topbar_title', 'Tambah Ekstrakurikuler Baru')

@section('styles')
<style>
.form-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 1px 4px rgba(0,0,0,.06);
    padding: 2rem;
    max-width: 680px;
    margin: 0 auto;
}
.form-card-head {
    border-bottom: 1px solid #f1f5f9;
    padding-bottom: 1.25rem;
    margin-bottom: 1.5rem;
}
.form-card-head h2 { font-size: 1.25rem; font-weight: 800; color: #0b1f36; margin: 0 0 .25rem; }
.form-card-head p { font-size: .835rem; color: #64748b; margin: 0; }

.form-group { margin-bottom: 1.25rem; }
.form-label { display: block; font-size: .82rem; font-weight: 700; color: #334155; margin-bottom: .4rem; }
.form-select, .form-input, .form-textarea {
    width: 100%;
    padding: .65rem .95rem;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    font-size: .85rem;
    font-family: 'Inter', sans-serif;
    color: #1e293b;
    background: #fff;
    outline: none;
    transition: border-color .2s, box-shadow .2s;
}
.form-select:focus, .form-input:focus, .form-textarea:focus {
    border-color: #1a6b8a;
    box-shadow: 0 0 0 3px rgba(26,107,138,.1);
}
.form-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem; }

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: .75rem;
    padding-top: 1rem;
    border-top: 1px solid #f1f5f9;
    margin-top: 1.5rem;
}
.btn-cancel {
    padding: .6rem 1.2rem;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    font-size: .835rem;
    font-weight: 600;
    color: #64748b;
    background: #fff;
    text-decoration: none;
    transition: all .15s;
}
.btn-cancel:hover { border-color: #cbd5e1; color: #334155; background: #f8fafc; }
.btn-submit {
    padding: .6rem 1.35rem;
    background: linear-gradient(135deg, #0d3b5e, #1a6b8a);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: .835rem;
    font-weight: 700;
    cursor: pointer;
    transition: opacity .2s;
    font-family: 'Inter', sans-serif;
}
.btn-submit:hover { opacity: .9; }

.alert-danger {
    padding: .85rem 1.25rem;
    border-radius: 10px;
    font-size: .835rem;
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #991b1b;
    margin-bottom: 1.25rem;
}
@media(max-width:640px){.form-grid-3{grid-template-columns:1fr}}
</style>
@endsection

@section('content')
<div class="form-card">
    <div class="form-card-head">
        <h2>Tambah Ekstrakurikuler Baru</h2>
        <p>Isi formulir untuk menambahkan kegiatan ekstrakurikuler baru di SIM-EKSIS.</p>
    </div>

    @if($errors->any())
        <div class="alert-danger">
            @foreach($errors->all() as $e) <div>• {{ $e }}</div> @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.ekstrakurikuler.store') }}">
        @csrf

        <div class="form-group">
            <label class="form-label" for="nama">Nama Ekstrakurikuler <span style="color:#ef4444">*</span></label>
            <input id="nama" type="text" name="nama" class="form-input" placeholder="Contoh: Pramuka, Futsal, Basket, Paskibra" value="{{ old('nama') }}" required autofocus>
        </div>

        <div class="form-group">
            <label class="form-label" for="deskripsi">Deskripsi Kegiatan</label>
            <textarea id="deskripsi" name="deskripsi" rows="3" class="form-textarea" placeholder="Jelaskan secara singkat mengenai deskripsi dan tujuan ekstrakurikuler ini...">{{ old('deskripsi') }}</textarea>
        </div>

        <div class="form-group">
            <label class="form-label" for="pembina_id">Pembina Ekstrakurikuler <span style="color:#ef4444">*</span></label>
            <select id="pembina_id" name="pembina_id" class="form-select" required>
                <option value="">-- Pilih Pembina --</option>
                @foreach($pembinas as $pembina)
                    <option value="{{ $pembina->id }}" {{ old('pembina_id') == $pembina->id ? 'selected' : '' }}>
                        {{ $pembina->name }} ({{ $pembina->email }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-grid-3">
            <div class="form-group">
                <label class="form-label" for="jadwal">Jadwal Pelaksanaan <span style="color:#ef4444">*</span></label>
                <input id="jadwal" type="text" name="jadwal" class="form-input" placeholder="Misal: Jumat, 15:30" value="{{ old('jadwal') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="lokasi">Lokasi Kegiatan <span style="color:#ef4444">*</span></label>
                <input id="lokasi" type="text" name="lokasi" class="form-input" placeholder="Misal: Lapangan Utama" value="{{ old('lokasi') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="kuota">Kuota Anggota <span style="color:#ef4444">*</span></label>
                <input id="kuota" type="number" min="1" name="kuota" class="form-input" placeholder="Misal: 30" value="{{ old('kuota', 30) }}" required>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.ekstrakurikuler.index') }}" class="btn-cancel">Batal</a>
            <button type="submit" class="btn-submit">Simpan Ekstrakurikuler</button>
        </div>
    </form>
</div>
@endsection
