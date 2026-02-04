@extends('template-user.layout')
@section('title', 'Data Barang Keluar Saya')
@section('css')@endsection

@section('konten')
<div class="card">
  <h5 class="card-header d-flex justify-content-between align-items-center">
    Data Barang Keluar Saya
    <a href="{{ route('user.barang-keluar.create') }}" class="btn btn-primary btn-sm">+ Tambah</a>
  </h5>

  <div class="table-responsive text-nowrap">
    <table class="table">
      <thead>
        <tr>
          <th>Barang</th>
          <th>Tanggal</th>
          <th>Tujuan</th>
          <th>Kondisi</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody class="table-border-bottom-0">
        @forelse ($data as $item)
        <tr>
          <td>{{ $item->barang->kode_barang ?? '-' }} - {{ $item->barang->nama_barang ?? '-' }}</td>
          <td>{{ $item->tanggal_keluar }}</td>
          <td>{{ Str::limit($item->tujuan ?? '-', 50) }}</td>
          <td>{{ $item->kondisi_saat_keluar ?? '-' }}</td>
          <td>
            <div class="dropdown">
              <button class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i class="bx bx-dots-vertical-rounded"></i></button>
              <div class="dropdown-menu">
                <a class="dropdown-item" href="{{ route('user.barang-keluar.show', $item->id) }}">Detail</a>
                <a class="dropdown-item" href="{{ route('user.barang-keluar.edit', $item->id) }}">Edit</a>
              
              </div>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-center text-muted">Belum ada data barang keluar.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
