@extends('template-admin2.layout')
@section('title', 'Index Page')
@section('css')
@endsection
@section('konten')
<div class="card">
  <h5 class="card-header">Detail User</h5>

  <div class="card-body">
    <table class="table table-borderless">
      <tr>
        <th width="200">Nama</th>
        <td>{{ $data->name }}</td>
      </tr>
      <tr>
        <th>Username</th>
        <td>{{ $data->Username }}</td>
      </tr>
      <tr>
        <th>Role</th>
        <td>
          <span class="badge bg-label-info">
            {{ $data->role->role ?? '-' }}
          </span>
        </td>
      </tr>
      <tr>
        <th>Dibuat</th>
        <td>{{ $data->created_at }}</td>
      </tr>
    </table>

    <div class="d-flex justify-content-end">
      <a href="{{ route('user.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
  </div>
</div>

@endsection


