@extends('template-admin2.layout')
@section('title', 'Index Page')
@section('css')
@endsection
@section('konten')
<div class="card col-12">
  <h5 class="card-header">Detail Barang</h5>
  <div class="card-body">
    <div class="mb-3"><strong>Kode:</strong> {{ $barang->kode_barang }}</div>
    <div class="mb-3"><strong>Nama:</strong> {{ $barang->nama_barang }}</div>
    <div class="mb-3"><strong>Merek:</strong> {{ $barang->merek }}</div>
    <div class="mb-3"><strong>Kondisi:</strong> {{ $barang->kondisi }}</div>
    <div class="mb-3"><strong>Deskripsi:</strong> {{ $barang->deskripsi }}</div>

    <a href="{{ route('barang.index') }}" class="btn btn-secondary">Kembali</a>
  </div>
</div>

@endsection


