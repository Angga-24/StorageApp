@extends('template-admin2.layout')
@section('title', 'Index Page')
@section('css')
@endsection
@section('konten')
<div class="card">
  <h5 class="card-header d-flex justify-content-between">
    Data User
    <a href="{{ route('user.create') }}" class="btn btn-primary btn-sm">
      + Tambah User
    </a>
  </h5>

  <div class="table-responsive text-nowrap">
    <table class="table">
      <thead>
        <tr>
          <th>Nama</th>
          <th>Username</th>
          <th>Role</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody class="table-border-bottom-0">
        @foreach ($data as $item)
        <tr>
          <td>
            <i class="bx bx-user text-primary me-2"></i>
            {{ $item->name }}
          </td>
          <td>{{ $item->Username }}</td>
          <td>
            <span class="badge bg-label-info">
              {{ $item->role->role ?? '-' }}
            </span>
          </td>
          <td>
            <span class="badge bg-label-success">Active</span>
          </td>
          <td>
            <div class="dropdown">
              <button class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                <i class="bx bx-dots-vertical-rounded"></i>
              </button>
              <div class="dropdown-menu">
                <a class="dropdown-item" href="{{ route('user.show', $item->id) }}">Detail</a>
                <a class="dropdown-item" href="{{ route('user.edit', $item->id) }}">Edit</a>
                <form method="POST" action="{{ route('user.destroy', $item->id) }}">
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


