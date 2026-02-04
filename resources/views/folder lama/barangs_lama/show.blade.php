@extends('template_admin.layout')

@section('title', 'Detail Barang')

@section('content')
    <div class="card">
        <div class="card-header">
            <h5>Detail Barang</h5>
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th width="30%">Kode Barang</th>
                    <td>{{ $barang->kode_barang }}</td>
                </tr>
                <tr>
                    <th>Nama Barang</th>
                    <td>{{ $barang->nama_barang }}</td>
                </tr>
                <tr>
                    <th>Merek</th>
                    <td>{{ $barang->merek ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Stok</th>
                    <td>{{ $barang->stok }}</td>
                </tr>
                <tr>
                    <th>Kondisi</th>
                    <td>{{ ucfirst($barang->kondisi) }}</td>
                </tr>
                <tr>
                    <th>Tanggal</th>
                    <td>{{ $barang->tgl }}</td>
                </tr>
                <tr>
                    <th>Foto</th>
                    <td>
                        @if ($barang->foto)
                            <img src="{{ asset('storage/' . $barang->foto) }}" width="150">
                        @else
                            <span class="text-muted">Tidak ada foto</span>
                        @endif
                    </td>
                </tr>
            </table>

            <a href="{{ route('barangs.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>
@endsection
