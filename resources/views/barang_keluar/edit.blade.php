@extends('template-admin2.layout')

@section('title', 'Edit Barang Keluar')

@section('css')
@endsection

@section('konten')
<div class="card">
  <h5 class="card-header">
    Edit Barang Keluar
  </h5>

  <div class="card-body">
    <form method="POST" action="{{ route('barang-keluar.update', $item->id) }}">
      @csrf
      @method('PUT')

      {{-- Barang --}}
      <div class="mb-3">
        <label class="form-label">Barang</label>
        <select name="barang_id" class="form-select" required>
          @foreach ($barangs as $barang)
            <option value="{{ $barang->id }}"
              {{ $item->barang_id == $barang->id ? 'selected' : '' }}>
              {{ $barang->nama_barang }}
            </option>
          @endforeach
        </select>
      </div>

      {{-- Tanggal Keluar --}}
      <div class="mb-3">
        <label class="form-label">Tanggal Keluar</label>
        <input
          type="date"
          name="tanggal_keluar"
          class="form-control"
          value="{{ $item->tanggal_keluar }}"
          required
        >
      </div>

      {{-- Tujuan --}}
      <div class="mb-3">
        <label class="form-label">Tujuan</label>
        <input
          type="text"
          name="tujuan"
          class="form-control"
          value="{{ $item->tujuan }}"
        >
      </div>

      {{-- Kondisi Saat Keluar --}}
      <div class="mb-3">
        <label class="form-label">Kondisi Saat Keluar</label>
        <select name="kondisi_saat_keluar" class="form-select">
          <option value="">-- Pilih Kondisi --</option>
          <option value="baik" {{ $item->kondisi_saat_keluar == 'baik' ? 'selected' : '' }}>
            Baik
          </option>
          <option value="rusak" {{ $item->kondisi_saat_keluar == 'rusak' ? 'selected' : '' }}>
            Rusak
          </option>
          <option value="perlu perbaikan" {{ $item->kondisi_saat_keluar == 'perlu perbaikan' ? 'selected' : '' }}>
            Perlu Perbaikan
          </option>
        </select>
      </div>

      {{-- Keterangan --}}
      <div class="mb-4">
        <label class="form-label">Keterangan</label>
        <textarea
          name="keterangan"
          class="form-control"
          rows="3"
        >{{ $item->keterangan }}</textarea>
      </div>

      {{-- Button --}}
      <div class="d-flex justify-content-end">
        <a href="{{ route('barang-keluar.index') }}" class="btn btn-secondary me-2">
          Kembali
        </a>
        <button type="submit" class="btn btn-warning">
          Update
        </button>
      </div>
    </form>
  </div>
</div>
@endsection
