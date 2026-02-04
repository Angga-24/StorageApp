@extends('template_admin.layout')

@section('title', 'Laporan Barang')

@section('content')
<div class="card mb-3">
    <div class="card-header">
        <h5>Filter Laporan Barang</h5>
    </div>

    <div class="card-body">
        <form method="GET" action="{{ route('barangs.laporan') }}">
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control"
                           value="{{ request('tanggal') }}">
                </div>

                <div class="form-group col-md-4">
                    <label>Bulan</label>
                    <select name="bulan" class="form-control">
                        <option value="">-- Pilih Bulan --</option>
                        @for ($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}"
                                {{ request('bulan') == $i ? 'selected' : '' }}>
                                {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="form-group col-md-4">
                    <label>Tahun</label>
                    <select name="tahun" class="form-control">
                        <option value="">-- Pilih Tahun --</option>
                        @for ($y = date('Y'); $y >= 2020; $y--)
                            <option value="{{ $y }}"
                                {{ request('tahun') == $y ? 'selected' : '' }}>
                                {{ $y }}
                            </option>
                        @endfor
                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                Tampilkan Laporan
            </button>
            <a href="{{ route('barangs.laporan') }}" class="btn btn-secondary">
                Reset
            </a>
        </form>
    </div>
</div>

{{-- HASIL LAPORAN --}}
<div class="card">
    <div class="card-header">
        <h5>Hasil Laporan</h5>
    </div>

    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Merek</th>
                    <th>Stok</th>
                    <th>Kondisi</th>
                    <th>Tanggal Input</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($barangs as $index => $barang)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $barang->kode_barang }}</td>
                        <td>{{ $barang->nama_barang }}</td>
                        <td>{{ $barang->merek ?? '-' }}</td>
                        <td>{{ $barang->stok }}</td>
                        <td>{{ ucfirst($barang->kondisi) }}</td>
                        <td>{{ $barang->tgl }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            Silakan pilih filter untuk menampilkan laporan
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
