@extends('template_admin.layout')

@section('title', 'Tambah Barang')

@section('content')
<div class="card">
    <div class="card-header">
        <h5>Tambah Barang</h5>
    </div>

    <div class="card-body">
        <form action="{{ route('barangs.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label>Kode Barang</label>
                <input type="text" name="kode_barang" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Merek</label>
                <input type="text" name="merek" class="form-control">
            </div>

            <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stok" class="form-control" min="0" required>
            </div>

            <div class="form-group">
                <label>Kondisi</label>
                <select name="kondisi" class="form-control" required>
                    <option value="baik">Baik</option>
                    <option value="rusak">Rusak</option>
                    <option value="perlu perbaikan">Perlu Perbaikan</option>
                </select>
            </div>

            <div class="form-group">
                <label>Tanggal</label>
                <input type="date" name="tgl" class="form-control-file">
            </div>
            <div class="form-group">
                <label>Foto</label>
                <input type="file" name="foto" class="form-control-file">
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan
            </button>
            <a href="{{ route('barangs.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</div>
@endsection
