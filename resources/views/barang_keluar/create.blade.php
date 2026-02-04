@extends('template-admin2.layout')
@section('title', 'Index Page')
@section('css')
@endsection
@section('konten')
<div class="card">
  <h5 class="card-header">
    Tambah Barang Keluar
  </h5>

  <div class="card-body">
    <form method="POST" action="{{ route('barang-keluar.store') }}">
      @csrf

      <div class="mb-3">
        <label class="form-label">Barang</label>
        <select name="barang_id" class="form-select" required>
          <option value="">-- Pilih Barang --</option>
          @foreach ($barangs as $barang)
            <option value="{{ $barang->id }}">
              {{ $barang->nama_barang }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Tanggal Keluar</label>
        <input type="date" name="tanggal_keluar" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Tujuan</label>
        <input type="text" name="tujuan" class="form-control" placeholder="Contoh: Ruang IT">
      </div>

      <div class="mb-3">
        <label class="form-label">Kondisi Saat Keluar</label>
        <select name="kondisi_saat_keluar" class="form-select">
          <option value="baik">Baik</option>
          <option value="rusak">Rusak</option>
          <option value="perlu perbaikan">Perlu Perbaikan</option>
        </select>
      </div>

      <div class="mb-4">
        <label class="form-label">Keterangan</label>
        <textarea name="keterangan" class="form-control" rows="3"></textarea>
      </div>

      <div class="d-flex justify-content-end">
        <a href="{{ route('barang-keluar.index') }}" class="btn btn-secondary me-2">
          Kembali
        </a>
        <button class="btn btn-primary">
          Simpan
        </button>
      </div>
    </form>
  </div>
</div>

@endsection


