@extends('template-admin2.layout')
@section('title', 'Index Page')
@section('css')
@endsection
@section('konten')
<div class="card w-100">
  <h5 class="card-header">Tambah Role</h5>
  <div class="card-body">
    <form action="{{ route('roles.store') }}" method="POST">
      @csrf

<div class="mb-4">
  <label class="form-label">Nama Role</label>
  <select name="role" class="form-select" required>
    <option value="">-- Pilih Role --</option>
    <option value="admin">Admin</option>
    <option value="user">User</option>
  </select>
</div>


      <div class="d-flex justify-content-end">
        <a href="{{ route('roles.index') }}" class="btn btn-secondary me-2">Kembali</a>
        <button class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

@endsection


