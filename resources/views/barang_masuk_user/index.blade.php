@extends('template-user.layout')
@section('title', 'Data Barang Masuk Saya')
@section('css')@endsection

@section('konten')
<div class="card">
  <h5 class="card-header d-flex justify-content-between align-items-center">
    Data Barang Masuk Saya
    <a href="{{ route('user.barang-masuk.create') }}" class="btn btn-primary btn-sm">+ Tambah</a>
  </h5>

  <div class="table-responsive text-nowrap">
    <table class="table">
      <thead>
        <tr>
          <th>Barang</th>
          <th>Tanggal</th>
          <th>Jumlah</th>
          <th>Keterangan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody class="table-border-bottom-0">
        @forelse ($data as $item)
        <tr>
          <td>
            <i class="bx bx-box text-primary me-2"></i>
            {{ $item->barang->kode_barang ?? '-' }} - {{ $item->barang->nama_barang ?? '-' }}
          </td>
          <td>{{ $item->tanggal_masuk }}</td>
          <td><span class="badge bg-label-success">{{ $item->jumlah }}</span></td>
          <td>{{ Str::limit($item->keterangan ?? '-', 50) }}</td>
          <td>
            <div class="dropdown">
              <button class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                <i class="bx bx-dots-vertical-rounded"></i>
              </button>
              <div class="dropdown-menu">
                <a class="dropdown-item" href="{{ route('user.barang-masuk.show', $item->id) }}">Detail</a>
                <a class="dropdown-item" href="{{ route('user.barang-masuk.edit', $item->id) }}">Edit</a>

              </div>
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="5" class="text-center text-muted">Belum ada data barang masuk.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
