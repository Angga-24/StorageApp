@extends('template-admin2.layout')
@section('title', 'Index Page')
@section('css')
@endsection
@section('konten')
<div class="card w-100">
  <h5 class="card-header">Edit Role</h5>
  <div class="card-body">
    <form action="{{ route('roles.update', $role->id) }}" method="POST">
      @csrf @method('PUT')

      <div class="mb-4">
        <label class="form-label">Nama Role</label>
        <input type="text" name="role" class="form-control" value="{{ $role->role }}" required>
      </div>

      <div class="d-flex justify-content-end">
        <a href="{{ route('roles.index') }}" class="btn btn-secondary me-2">Kembali</a>
        <button class="btn btn-primary">Update</button>
      </div>
    </form>
  </div>
</div>

@endsection


