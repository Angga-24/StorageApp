@extends('template-user.layout')

@section('title', 'Dashboard User')
@section('css')@endsection

@section('konten')
<div class="row g-4">

  <!-- Card 1: Total Transaksi Masuk -->
  <div class="col-md-6 col-xl-4">
    <div class="card h-100">
      <div class="card-body">
        <div class="card-title d-flex align-items-start justify-content-between mb-3">
          <div>
            <h6 class="mb-0">Barang Masuk</h6>
            <small class="text-muted">Total yang Anda input</small>
          </div>
          <div class="avatar">
            <img src="{{ asset('assets/img/icons/unicons/wallet-info.png') }}" alt="in" class="rounded" />
          </div>
        </div>

        <h3 class="mb-2">{{ $totalMasukTrans }}</h3>
        <p class="mb-0 text-muted">Total unit masuk: <strong>{{ $totalJumlahMasuk }}</strong></p>
        <div class="mt-3">
          <a href="{{ route('user.barang-masuk.index') }}" class="btn btn-sm btn-outline-primary">Lihat semua</a>
          <a href="{{ route('user.barang-masuk.create') }}" class="btn btn-sm btn-primary">Tambah</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Card 2: Total Barang Keluar -->
  <div class="col-md-6 col-xl-4">
    <div class="card h-100">
      <div class="card-body">
        <div class="card-title d-flex align-items-start justify-content-between mb-3">
          <div>
            <h6 class="mb-0">Barang Keluar</h6>
            <small class="text-muted">Total yang Anda catat</small>
          </div>
          <div class="avatar">
            <img src="{{ asset('assets/img/icons/unicons/wallet.png') }}" alt="out" class="rounded" />
          </div>
        </div>

        <h3 class="mb-2">{{ $totalKeluarTrans }}</h3>
        <p class="mb-0 text-muted">Periksa catatan keluar Anda</p>
        <div class="mt-3">
          <a href="{{ route('user.barang-keluar.index') }}" class="btn btn-sm btn-outline-primary">Lihat semua</a>
          <a href="{{ route('user.barang-keluar.create') }}" class="btn btn-sm btn-primary">Tambah</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Card 3: Grafik 7 hari -->
<div class="col-12 col-xl-4">
  <div class="card h-100">
    <div class="card-body">
      <div class="card-title d-flex align-items-start justify-content-between mb-3">
        <div>
          <h6 class="mb-0">Aktivitas 7 Hari</h6>
          <small class="text-muted">Masuk vs Keluar</small>
        </div>
      </div>

      <div
        id="chart-7days"
        data-labels='@json($chartLabels)'
        data-masuk='@json($chartMasuk)'
        data-keluar='@json($chartKeluar)'
        style="height:220px;">
      </div>

      <small class="text-muted">
        Grafik transaksi 7 hari terakhir
      </small>
    </div>
  </div>
</div>


</div>

<!-- Recent lists -->
<div class="row g-4 mt-3">
  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <h5 class="card-title mb-0">Recent - Barang Masuk</h5>
          <div class="small text-muted">latest</div>
        </div>

        <ul class="list-group list-group-flush">
          @forelse ($recentMasuk as $m)
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <div>
                <strong>{{ $m->barang->kode_barang ?? '-' }}</strong>
                <div class="small text-muted">{{ $m->barang->nama_barang ?? '-' }}</div>
                <div class="small text-muted">Jumlah: {{ $m->jumlah }}</div>
              </div>
              <div class="text-end">
                <div class="small text-muted">{{ \Carbon\Carbon::parse($m->tanggal_masuk)->format('d M Y') }}</div>
                <a href="{{ route('user.barang-masuk.show', $m->id) }}" class="btn btn-sm btn-outline-secondary mt-2">Detail</a>
              </div>
            </li>
          @empty
            <li class="list-group-item text-center text-muted">Belum ada data.</li>
          @endforelse
        </ul>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <h5 class="card-title mb-0">Recent - Barang Keluar</h5>
          <div class="small text-muted">latest</div>
        </div>

        <ul class="list-group list-group-flush">
          @forelse ($recentKeluar as $k)
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <div>
                <strong>{{ $k->barang->kode_barang ?? '-' }}</strong>
                <div class="small text-muted">{{ $k->barang->nama_barang ?? '-' }}</div>
                <div class="small text-muted">Tujuan: {{ $k->tujuan ?? '-' }}</div>
              </div>
              <div class="text-end">
                <div class="small text-muted">{{ \Carbon\Carbon::parse($k->tanggal_keluar)->format('d M Y') }}</div>
                <a href="{{ route('user.barang-keluar.show', $k->id) }}" class="btn btn-sm btn-outline-secondary mt-2">Detail</a>
              </div>
            </li>
          @empty
            <li class="list-group-item text-center text-muted">Belum ada data.</li>
          @endforelse
        </ul>
      </div>
    </div>
  </div>
</div>

@endsection



