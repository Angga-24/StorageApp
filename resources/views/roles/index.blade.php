@extends('template-admin2.layout')
@section('title', 'Index Page')
@section('css')
@endsection
@section('konten')
<div class="card">
  <h5 class="card-header d-flex justify-content-between align-items-center">
    Data Role
    <a href="{{ route('roles.create') }}" class="btn btn-primary btn-sm">+ Tambah Role</a>
  </h5>

  <div class="table-responsive text-nowrap">
    <table class="table">
      <thead>
        <tr>
          <th>Role</th>
          <th>Jumlah User</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody class="table-border-bottom-0">
        @foreach ($data as $item)
        <tr>
          <td>
            <i class="icon-base bx bx-user-pin icon-md text-primary me-2"></i>
            {{ $item->role }}
          </td>
          <td>{{ $item->users->count() }}</td>
          <td>
            <span class="badge bg-label-success">Active</span>
          </td>
          <td>
            <div class="dropdown">
              <button class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                <i class="icon-base bx bx-dots-vertical-rounded"></i>
              </button>
              <div class="dropdown-menu">
                <a class="dropdown-item" href="{{ route('roles.show', $item->id) }}">Detail</a>
                <a class="dropdown-item" href="{{ route('roles.edit', $item->id) }}">Edit</a>
                <form action="{{ route('roles.destroy', $item->id) }}" method="POST">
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


