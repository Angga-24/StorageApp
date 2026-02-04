@extends('template-admin2.layout')
@section('title', 'Index Page')
@section('css')
@endsection
@section('konten')
<div class="card">
  <h5 class="card-header">Tambah User</h5>

  <div class="card-body">
    <form method="POST" action="{{ route('user.store') }}">
      @csrf

      <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="name" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="Username" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>

      <div class="mb-4">
        <label class="form-label">Role</label>
        <select name="role_id" class="form-select">
          <option value="">-- Pilih Role --</option>
          @foreach ($roles as $role)
            <option value="{{ $role->id }}">{{ $role->role }}</option>
          @endforeach
        </select>
      </div>

      <div class="d-flex justify-content-end">
        <a href="{{ route('user.index') }}" class="btn btn-secondary me-2">Kembali</a>
        <button class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

@endsection


