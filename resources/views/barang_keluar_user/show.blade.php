@extends('template-user.layout')
@section('title', 'Detail Barang Keluar')
@section('css')@endsection

@section('konten')
<div class="card col-12">
  <h5 class="card-header">Detail Barang Keluar</h5>
  <div class="card-body">
    <p><strong>Barang:</strong> {{ $item->barang->kode_barang ?? '-' }} - {{ $item->barang->nama_barang ?? '-' }}</p>
    <p><strong>Tanggal:</strong> {{ $item->tanggal_keluar }}</p>
    <p><strong>Tujuan:</strong> {{ $item->tujuan ?? '-' }}</p>
    <p><strong>Kondisi Saat Keluar:</strong> {{ $item->kondisi_saat_keluar ?? '-' }}</p>
    <p><strong>Keterangan:</strong> {{ $item->keterangan ?? '-' }}</p>
    <p><strong>Input Oleh:</strong> {{ $item->creator->name ?? '-' }}</p>

    <div class="d-flex justify-content-end mt-3">
      <a href="{{ route('user.barang-keluar.index') }}" class="btn btn-secondary me-2">Kembali</a>
      <a href="{{ route('user.barang-keluar.edit', $item->id) }}" class="btn btn-warning">Edit</a>
    </div>
  </div>
</div>
@endsection
