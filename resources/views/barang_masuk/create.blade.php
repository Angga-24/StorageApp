@extends('template-admin2.layout')
@section('title', 'Index Page')
@section('css')
@endsection
@section('konten')
<div class="card col-12">
  <h5 class="card-header">Tambah Barang Masuk</h5>
  <div class="card-body">
    <form method="POST" action="{{ route('barang-masuk.store') }}">
      @csrf

      <div class="mb-4">
        <label class="form-label">Barang</label>
        <select name="barang_id" class="form-select">
          @foreach ($barangs as $barang)
            <option value="{{ $barang->id }}">
              {{ $barang->kode_barang }} - {{ $barang->nama_barang }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="mb-4">
        <label class="form-label">Tanggal Masuk</label>
        <input type="date" name="tanggal_masuk" class="form-control">
      </div>

      <div class="mb-4">
        <label class="form-label">Jumlah</label>
        <input type="number" name="jumlah" class="form-control">
      </div>

      <div class="mb-4">
        <label class="form-label">Keterangan</label>
        <textarea name="keterangan" class="form-control"></textarea>
      </div>

      <button class="btn btn-primary">Simpan</button>
    </form>
  </div>
</div>

@endsection


