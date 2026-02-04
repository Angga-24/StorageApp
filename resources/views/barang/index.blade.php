@extends('template-admin2.layout')
@section('title', 'Index Page')
@section('css')
@endsection
@section('konten')
<div class="card">
  <h5 class="card-header d-flex justify-content-between">
    Data Barang
    <a href="{{ route('barang.create') }}" class="btn btn-primary btn-sm">+ Tambah</a>
  </h5>

  <div class="table-responsive text-nowrap">
    <table class="table">
      <thead>
        <tr>
          <th>Nama</th>
          <th>Merek</th>
          <th>Stok</th>
          <th>Kondisi</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody class="table-border-bottom-0">
        @foreach ($barangs as $barang)
        <tr>
          <td>{{ $barang->nama_barang }}</td>
          <td>{{ $barang->merek ?? '-' }}</td>
          <td>{{ $barang->stok }}</td>
          <td>
            <span class="badge bg-label-primary">
              {{ ucfirst($barang->kondisi) }}
            </span>
          </td>
          <td>
            <div class="dropdown">
              <button class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                <i class="bx bx-dots-vertical-rounded"></i>
              </button>
              <div class="dropdown-menu">
                <a class="dropdown-item" href="{{ route('barang.show', $barang->id) }}">Detail</a>
                <a class="dropdown-item" href="{{ route('barang.edit', $barang->id) }}">Edit</a>
                <form action="{{ route('barang.destroy', $barang->id) }}" method="POST">
                  @csrf @method('DELETE')
                  <button class="dropdown-item text-danger">Hapus</button>
                </form>
              </div>
            </div>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

@endsection


