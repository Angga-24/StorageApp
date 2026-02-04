@extends('template-admin2.layout')
@section('title', 'Index Page')
@section('css')
@endsection
@section('konten')
<div class="card col-12">
  <h5 class="card-header">Tambah Barang</h5>
  <div class="card-body">
    <form method="POST" action="{{ route('barang.store') }}">
      @csrf

      <div class="mb-4">
        <label class="form-label">Kode Barang</label>
        <input name="kode_barang" class="form-control">
      </div>

      <div class="mb-4">
        <label class="form-label">Nama Barang</label>
        <input name="nama_barang" class="form-control">
      </div>

      <div class="mb-4">
        <label class="form-label">Merek</label>
        <input name="merek" class="form-control">
      </div>

      <div class="mb-4">
        <label class="form-label">Kondisi</label>
        <select name="kondisi" class="form-select">
          <option value="baik">Baik</option>
          <option value="rusak">Rusak</option>
          <option value="perlu perbaikan">Perlu Perbaikan</option>
        </select>
      </div>

      <div class="mb-4">
        <label class="form-label">Jumlah</label>
        <input type="number" name="stok" class="form-control">
      </div>

      <div class="mb-4">
        <label class="form-label">Tanggal</label>
        <input type="date" name="tgl" class="form-control">
      </div>

      <div class="mb-4">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-control"></textarea>
      </div>

      <button class="btn btn-primary">Simpan</button>
    </form>
  </div>
</div>

@endsection


