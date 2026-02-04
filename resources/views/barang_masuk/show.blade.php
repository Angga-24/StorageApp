@extends('template-admin2.layout')
@section('title', 'Index Page')
@section('css')
@endsection
@section('konten')
<div class="card col-12">
  <h5 class="card-header">Detail Barang Masuk</h5>
  <div class="card-body">
    <p><strong>Barang:</strong> {{ $item->barang->nama_barang }}</p>
    <p><strong>Tanggal:</strong> {{ $item->tanggal_masuk }}</p>
    <p><strong>Jumlah:</strong> {{ $item->jumlah }}</p>
    <p><strong>Keterangan:</strong> {{ $item->keterangan }}</p>
    <p><strong>Input Oleh:</strong> {{ $item->creator->name ?? '-' }}</p>

    <a href="{{ route('barang-masuk.index') }}" class="btn btn-secondary">Kembali</a>
  </div>
</div>

@endsection


