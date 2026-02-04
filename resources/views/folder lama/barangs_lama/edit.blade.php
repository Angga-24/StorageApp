@extends('template_admin.layout')

@section('title', 'Edit Barang')

@section('content')
<div class="card">
    <div class="card-header">
        <h5>Edit Barang</h5>
    </div>

    <div class="card-body">
        <form action="{{ route('barangs.update', $barang->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Kode Barang</label>
                <input type="text" name="kode_barang" class="form-control"
                       value="{{ $barang->kode_barang }}" required>
            </div>

            <div class="form-group">
                <label>Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control"
                       value="{{ $barang->nama_barang }}" required>
            </div>

            <div class="form-group">
                <label>Merek</label>
                <input type="text" name="merek" class="form-control"
                       value="{{ $barang->merek }}">
            </div>

            <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stok" class="form-control"
                       value="{{ $barang->stok }}" min="0" required>
            </div>

            <div class="form-group">
                <label>Kondisi</label>
                <select name="kondisi" class="form-control">
                    <option value="baik" {{ $barang->kondisi == 'baik' ? 'selected' : '' }}>Baik</option>
                    <option value="rusak" {{ $barang->kondisi == 'rusak' ? 'selected' : '' }}>Rusak</option>
                    <option value="perlu perbaikan" {{ $barang->kondisi == 'perlu perbaikan' ? 'selected' : '' }}>
                        Perlu Perbaikan
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label>Tanggal</label>
                <input type="date" name="tgl" class="form-control"
                       value="{{ $barang->tgl }}" required>
            </div>

            <div class="form-group">
                <label>Foto</label><br>
                @if ($barang->foto)
                    <img src="{{ asset('storage/'.$barang->foto) }}" width="100" class="mb-2">
                @endif
                <input type="file" name="foto" class="form-control-file">
            </div>

            <button type="submit" class="btn btn-primary">
                Update
            </button>
            <a href="{{ route('barangs.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</div>
@endsection
