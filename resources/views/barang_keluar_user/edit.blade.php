@extends('template-user.layout')
@section('title', 'Edit Barang Keluar')
@section('css')@endsection

@section('konten')
<div class="card col-12">
  <h5 class="card-header">Edit Barang Keluar</h5>
  <div class="card-body">
    <form method="POST" action="{{ route('user.barang-keluar.update', $item->id) }}">
      @csrf
      @method('PUT')

      <div class="mb-4">
        <label class="form-label">Barang</label>
        <select name="barang_id" class="form-select @error('barang_id') is-invalid @enderror" required>
          <option value="">-- Pilih Barang --</option>
          @foreach ($barangs as $barang)
            <option value="{{ $barang->id }}"
              {{ old('barang_id', $item->barang_id) == $barang->id ? 'selected' : '' }}>
              {{ $barang->kode_barang }} - {{ $barang->nama_barang }} (Stok: {{ $barang->stok }})
            </option>
          @endforeach
        </select>
        @error('barang_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="mb-4">
        <label class="form-label">Tanggal Keluar</label>
        <input type="date" name="tanggal_keluar" class="form-control" value="{{ old('tanggal_keluar', $item->tanggal_keluar) }}" required>
      </div>

      <div class="mb-4">
        <label class="form-label">Tujuan</label>
        <input type="text" name="tujuan" class="form-control" value="{{ old('tujuan', $item->tujuan) }}">
      </div>

      <div class="mb-4">
        <label class="form-label">Kondisi Saat Keluar</label>
        <select name="kondisi_saat_keluar" class="form-select">
          <option value="">-- Pilih Kondisi --</option>
          <option value="baik" {{ old('kondisi_saat_keluar', $item->kondisi_saat_keluar)=='baik' ? 'selected' : '' }}>Baik</option>
          <option value="rusak" {{ old('kondisi_saat_keluar', $item->kondisi_saat_keluar)=='rusak' ? 'selected' : '' }}>Rusak</option>
          <option value="perlu perbaikan" {{ old('kondisi_saat_keluar', $item->kondisi_saat_keluar)=='perlu perbaikan' ? 'selected' : '' }}>Perlu Perbaikan</option>
        </select>
      </div>

      <div class="mb-4">
        <label class="form-label">Keterangan</label>
        <textarea name="keterangan" class="form-control">{{ old('keterangan', $item->keterangan) }}</textarea>
      </div>

      <div class="d-flex justify-content-end">
        <a href="{{ route('user.barang-keluar.index') }}" class="btn btn-secondary me-2">Batal</a>
        <button class="btn btn-warning">Update</button>
      </div>
    </form>
  </div>
</div>
@endsection
