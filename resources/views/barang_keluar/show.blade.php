@extends('template-admin2.layout')
@section('title', 'Index Page')
@section('css')
@endsection
@section('konten')
<div class="card">
  <h5 class="card-header">
    Detail Barang Keluar
  </h5>

  <div class="card-body">
    <table class="table table-borderless">
      <tr>
        <th width="200">Barang</th>
        <td>{{ $data->barang->nama_barang ?? '-' }}</td>
      </tr>
      <tr>
        <th>Tanggal Keluar</th>
        <td>{{ $data->tanggal_keluar }}</td>
      </tr>
      <tr>
        <th>Tujuan</th>
        <td>{{ $data->tujuan ?? '-' }}</td>
      </tr>
      <tr>
        <th>Kondisi</th>
        <td>
          <span class="badge bg-label-info">
            {{ $data->kondisi_saat_keluar ?? '-' }}
          </span>
        </td>
      </tr>
      <tr>
        <th>Keterangan</th>
        <td>{{ $data->keterangan ?? '-' }}</td>
      </tr>
      <tr>
        <th>Input Oleh</th>
        <td>{{ $data->creator->name ?? '-' }}</td>
      </tr>
    </table>

    <div class="d-flex justify-content-end">
      <a href="{{ route('barang-keluar.index') }}" class="btn btn-secondary">
        Kembali
      </a>
    </div>
  </div>
</div>

@endsection


