@extends('template-admin2.layout')
@section('title', 'Index Page')
@section('css')
@endsection
@section('konten')
<div class="card">
  <h5 class="card-header d-flex justify-content-between">
    Data Barang Keluar
    <a href="{{ route('barang-keluar.create') }}" class="btn btn-primary btn-sm">
      + Tambah
    </a>
  </h5>

  <div class="table-responsive text-nowrap">
    <table class="table">
      <thead>
        <tr>
          <th>Barang</th>
          <th>Tanggal</th>
          <th>Tujuan</th>
          <th>Kondisi</th>
          <th>Input Oleh</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody class="table-border-bottom-0">
        @foreach ($data as $item)
        <tr>
          <td>
            <i class="bx bx-box text-danger me-2"></i>
            {{ $item->barang->nama_barang ?? '-' }}
          </td>
          <td>{{ $item->tanggal_keluar }}</td>
          <td>{{ $item->tujuan ?? '-' }}</td>
          <td>
            <span class="badge bg-label-info">
              {{ $item->kondisi_saat_keluar ?? '-' }}
            </span>
          </td>
          <td>{{ $item->creator->name ?? '-' }}</td>
          <td>
            <div class="dropdown">
              <button class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                <i class="bx bx-dots-vertical-rounded"></i>
              </button>
              <div class="dropdown-menu">
                <a class="dropdown-item" href="{{ route('barang-keluar.show', $item->id) }}">
                  Detail
                </a>
                <a class="dropdown-item" href="{{ route('barang-keluar.edit', $item->id) }}">
                  Edit
                </a>
                <form method="POST" action="{{ route('barang-keluar.destroy', $item->id) }}">
                  @csrf
                  @method('DELETE')
                  <button class="dropdown-item text-danger">
                    Hapus
                  </button>
                </form>
              </div>
            </div>
          </td>
        </tr>
        @endforeach

        @if ($data->count() === 0)
        <tr>
          <td colspan="6" class="text-center text-muted">
            Belum ada data barang keluar
          </td>
        </tr>
        @endif
      </tbody>
    </table>
  </div>
</div>

@endsection


