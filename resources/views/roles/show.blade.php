@extends('template-admin2.layout')
@section('title', 'Index Page')
@section('css')
@endsection
@section('konten')
<div class="card w-100">
  <h5 class="card-header">Detail Role</h5>
  <div class="card-body">
    <div class="mb-4">
      <label class="form-label">Nama Role</label>
      <input type="text" class="form-control" value="{{ $role->role }}" readonly>
    </div>

    <div class="mb-4">
      <label class="form-label">Jumlah User</label>
      <input type="text" class="form-control" value="{{ $role->users->count() }}" readonly>
    </div>

    <a href="{{ route('roles.index') }}" class="btn btn-secondary">Kembali</a>
  </div>
</div>

@endsection


