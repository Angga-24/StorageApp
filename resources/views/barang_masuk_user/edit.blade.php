@extends('template-user.layout')
@section('title', 'Edit Barang Masuk')
@section('css')@endsection

@section('konten')
<div class="card col-12">
  <h5 class="card-header">Edit Barang Masuk</h5>

  <div class="card-body">
    <form method="POST" action="{{ route('user.barang-masuk.update', $item->id) }}">
      @csrf
      @method('PUT')

      {{-- Barang --}}
      <div class="mb-4">
        <label class="form-label">Barang</label>
        <select name="barang_id" class="form-select @error('barang_id') is-invalid @enderror" required>
          <option value="">-- Pilih Barang --</option>
          @foreach ($barangs as $barang)
            <option value="{{ $barang->id }}"
              {{ old('barang_id', $item->barang_id) == $barang->id ? 'selected' : '' }}>
              {{ $barang->kode_barang }} - {{ $barang->nama_barang }}
            </option>
          @endforeach
        </select>
        @error('barang_id')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      {{-- Tanggal Masuk --}}
      <div class="mb-4">
        <label class="form-label">Tanggal Masuk</label>
        <input
          type="date"
          name="tanggal_masuk"
          class="form-control @error('tanggal_masuk') is-invalid @enderror"
          value="{{ old('tanggal_masuk', $item->tanggal_masuk) }}"
          required
        >
        @error('tanggal_masuk')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      {{-- Jumlah --}}
      <div class="mb-4">
        <label class="form-label">Jumlah</label>
        <input
          type="number"
          name="jumlah"
          class="form-control @error('jumlah') is-invalid @enderror"
          value="{{ old('jumlah', $item->jumlah) }}"
          min="1"
          required
        >
        @error('jumlah')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      {{-- Keterangan --}}
      <div class="mb-4">
        <label class="form-label">Keterangan</label>
        <textarea
          name="keterangan"
          class="form-control @error('keterangan') is-invalid @enderror"
          rows="3"
        >{{ old('keterangan', $item->keterangan) }}</textarea>
        @error('keterangan')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      {{-- Action --}}
      <div class="d-flex justify-content-end">
        <a href="{{ route('user.barang-masuk.index') }}" class="btn btn-secondary me-2">
          Batal
        </a>
        <button type="submit" class="btn btn-warning">
          Update
        </button>
      </div>
    </form>
  </div>
</div>
@endsection
