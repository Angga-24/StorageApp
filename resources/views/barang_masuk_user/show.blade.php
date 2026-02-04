@extends('template-user.layout')
@section('title', 'Detail Barang Masuk')
@section('css')@endsection

@section('konten')
<div class="card col-12">
  <h5 class="card-header">Detail Barang Masuk</h5>
  <div class="card-body">
    <p><strong>Barang:</strong> {{ $item->barang->kode_barang ?? '-' }} - {{ $item->barang->nama_barang ?? '-' }}</p>
    <p><strong>Tanggal:</strong> {{ $item->tanggal_masuk }}</p>
    <p><strong>Jumlah:</strong> {{ $item->jumlah }}</p>
    <p><strong>Keterangan:</strong> {{ $item->keterangan ?? '-' }}</p>
    <p><strong>Input Oleh:</strong> {{ $item->creator->name ?? '-' }}</p>

    <div class="d-flex justify-content-end mt-3">
      <a href="{{ route('user.barang-masuk.index') }}" class="btn btn-secondary me-2">Kembali</a>
      <a href="{{ route('user.barang-masuk.edit', $item->id) }}" class="btn btn-warning">Edit</a>
    </div>
  </div>
</div>
@endsection
