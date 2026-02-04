@extends('template-admin2.layout')
@section('title', 'Index Page')
@section('css')
@endsection
@section('konten')
<div class="card col-12">
  <h5 class="card-header">Edit Barang</h5>
  <div class="card-body">
    <form method="POST" action="{{ route('barang.update', $barang->id) }}">
      @csrf @method('PUT')

      <div class="mb-4">
        <label class="form-label">Nama Barang</label>
        <input name="nama_barang" value="{{ $barang->nama_barang }}" class="form-control">
      </div>

      <div class="mb-4">
        <label class="form-label">Merek</label>
        <input name="merek" value="{{ $barang->merek }}" class="form-control">
      </div>

      <div class="mb-4">
        <label class="form-label">Kondisi</label>
        <select name="kondisi" class="form-select">
          <option value="baik" @selected($barang->kondisi=='baik')>Baik</option>
          <option value="rusak" @selected($barang->kondisi=='rusak')>Rusak</option>
          <option value="perlu perbaikan" @selected($barang->kondisi=='perlu perbaikan')>Perlu Perbaikan</option>
        </select>
      </div>

      <div class="mb-4">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-control">{{ $barang->deskripsi }}</textarea>
      </div>

      <button class="btn btn-primary">Update</button>
    </form>
  </div>
</div>

@endsection


