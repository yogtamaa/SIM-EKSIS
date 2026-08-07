@extends('layouts.pembina')

@section('title', 'Buat Kegiatan')
@section('topbar_title', 'Buat Kegiatan Baru')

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
.form-card-head h2 { font-size: 1.25rem; font-weight: 800; color: #1e293b; margin: 0 0 .25rem; }
.form-card-head p { font-size: .835rem; color: #64748b; margin: 0; }

.form-group { margin-bottom: 1.25rem; }
.form-label { display: block; font-size: .82rem; font-weight: 700; color: #334155; margin-bottom: .4rem; }
.form-select, .form-input {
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
.form-select:focus, .form-input:focus {
    border-color: #1a6b8a;
    box-shadow: 0 0 0 3px rgba(26,107,138,.1);
}
.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }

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
</style>
@endsection

@section('content')
<div class="form-card">
    <div class="form-card-head">
        <h2>Buat Sesi Kegiatan Baru</h2>
        <p>Jadwalkan kegiatan ekstrakurikuler agar dapat dipindai oleh Sekretaris Ekskul saat presensi.</p>
    </div>

    @if($errors->any())
        <div class="alert-danger">
            @foreach($errors->all() as $e) <div>• {{ $e }}</div> @endforeach
        </div>
    @endif

    @if($ekskuls->isEmpty())
        <div style="text-align:center;padding:2rem 1rem;color:#94a3b8">
            <div style="font-weight:700;color:#64748b">Anda Belum Ditugaskan Sebagai Pembina</div>
            <div style="font-size:.82rem;margin-top:.2rem">Hubungi Admin/Kesiswaan untuk menetapkan Anda sebagai Pembina Ekskul.</div>
        </div>
    @else
        <form method="POST" action="{{ route('pembina.kegiatan.store') }}">
            @csrf

            <div class="form-group">
                <label class="form-label" for="ekskul_id">Pilih Ekstrakurikuler <span style="color:#ef4444">*</span></label>
                <select id="ekskul_id" name="ekskul_id" class="form-select" required>
                    <option value="">-- Pilih Ekstrakurikuler --</option>
                    @foreach ($ekskuls as $ekskul)
                        <option value="{{ $ekskul->id }}" {{ old('ekskul_id') == $ekskul->id ? 'selected' : '' }}>
                            {{ $ekskul->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="nama_kegiatan">Nama Kegiatan / Materi <span style="color:#ef4444">*</span></label>
                <input id="nama_kegiatan" type="text" name="nama_kegiatan" class="form-input" placeholder="Contoh: Latihan Rutin Mingguan / Pembekalan Lomba" value="{{ old('nama_kegiatan') }}" required autofocus>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="tanggal">Tanggal Pelaksanaan <span style="color:#ef4444">*</span></label>
                    <input id="tanggal" type="date" name="tanggal" class="form-input" value="{{ old('tanggal', now()->toDateString()) }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="jam">Jam Pelaksanaan <span style="color:#ef4444">*</span></label>
                    <input id="jam" type="time" name="jam" class="form-input" value="{{ old('jam', now()->format('H:i')) }}" required>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('pembina.kegiatan.index') }}" class="btn-cancel">Batal</a>
                <button type="submit" class="btn-submit">Simpan Kegiatan</button>
            </div>
        </form>
    @endif
</div>
@endsection
