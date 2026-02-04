@extends('template-admin2.layout')

@section('title', 'Dashboard')
@section('css')@endsection

@section('konten')
<div class="row g-4">

  <!-- Card: Total Barang -->
  <div class="col-md-6 col-xl-3">
    <div class="card h-100">
      <div class="card-body">
        <div class="card-title d-flex align-items-start justify-content-between mb-4">
          <div class="avatar flex-shrink-0">
            <img src="{{ asset('assets/img/icons/unicons/chart-success.png') }}" alt="items" class="rounded">
          </div>
          <div class="dropdown">
            <button class="btn p-0" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <i class="icon-base bx bx-dots-vertical-rounded text-body-secondary"></i>
            </button>
            <div class="dropdown-menu dropdown-menu-end">
              <a class="dropdown-item" href="javascript:void(0);">View More</a>
            </div>
          </div>
        </div>

        <p class="mb-1">Total Barang</p>
        <h4 class="card-title mb-3">{{ number_format($totalBarang) }}</h4>
        <small class="text-muted">Total jenis barang yang tersimpan</small>
      </div>
    </div>
  </div>

  <!-- Card: Total Stok -->
  <div class="col-md-6 col-xl-3">
    <div class="card h-100">
      <div class="card-body">
        <div class="card-title d-flex align-items-start justify-content-between mb-4">
          <div class="avatar flex-shrink-0">
            <img src="{{ asset('assets/img/icons/unicons/chart-success.png') }}" alt="stock" class="rounded">
          </div>
          <div class="dropdown">
            <button class="btn p-0" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <i class="icon-base bx bx-dots-vertical-rounded text-body-secondary"></i>
            </button>
            <div class="dropdown-menu dropdown-menu-end">
              <a class="dropdown-item" href="javascript:void(0);">View More</a>
            </div>
          </div>
        </div>

        <p class="mb-1">Total Stok</p>
        <h4 class="card-title mb-3">{{ number_format($totalStok) }}</h4>
        <small class="text-success fw-medium"><i class="icon-base bx bx-up-arrow-alt"></i> Real-time</small>
      </div>
    </div>
  </div>

  <!-- Card: Masuk Today -->
  <div class="col-md-6 col-xl-3">
    <div class="card h-100">
      <div class="card-body">
        <div class="card-title d-flex align-items-start justify-content-between mb-4">
          <div class="avatar flex-shrink-0">
            <img src="{{ asset('assets/img/icons/unicons/wallet-info.png') }}" alt="in" class="rounded">
          </div>
          <div class="dropdown">
            <button class="btn p-0" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <i class="icon-base bx bx-dots-vertical-rounded text-body-secondary"></i>
            </button>
            <div class="dropdown-menu dropdown-menu-end">
              <a class="dropdown-item" href="javascript:void(0);">View More</a>
            </div>
          </div>
        </div>

        <p class="mb-1">Barang Masuk (Hari ini)</p>
        <h4 class="card-title mb-3">{{ $barangMasukToday }}</h4>
        <small class="text-success fw-medium"><i class="icon-base bx bx-up-arrow-alt"></i> from today</small>
      </div>
    </div>
  </div>

  <!-- Card: Keluar Today -->
  <div class="col-md-6 col-xl-3">
    <div class="card h-100">
      <div class="card-body">
        <div class="card-title d-flex align-items-start justify-content-between mb-4">
          <div class="avatar flex-shrink-0">
            <img src="{{ asset('assets/img/icons/unicons/wallet.png') }}" alt="out" class="rounded">
          </div>
          <div class="dropdown">
            <button class="btn p-0" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <i class="icon-base bx bx-dots-vertical-rounded text-body-secondary"></i>
            </button>
            <div class="dropdown-menu dropdown-menu-end">
              <a class="dropdown-item" href="javascript:void(0);">View More</a>
            </div>
          </div>
        </div>

        <p class="mb-1">Barang Keluar (Hari ini)</p>
        <h4 class="card-title mb-3">{{ $barangKeluarToday }}</h4>
        <small class="text-danger fw-medium"><i class="icon-base bx bx-down-arrow-alt"></i> from today</small>
      </div>
    </div>
  </div>

</div>

<!-- Second row: kondisi & latest -->
<div class="row g-4 mt-3">
  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <h5 class="card-title mb-0">Kondisi Barang</h5>
          <div class="small text-muted">updated</div>
        </div>

        <div class="d-flex align-items-center">
          <div class="me-4">
            <h3 class="mb-0">{{ $barangBaik }}</h3>
            <small class="text-muted">Baik</small>
          </div>
          <div>
            <h3 class="mb-0">{{ $barangRusak }}</h3>
            <small class="text-muted">Rusak</small>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <h5 class="card-title mb-0">Barang Terbaru</h5>
          <div class="small text-muted">latest</div>
        </div>

        <ul class="list-group list-group-flush">
          @forelse ($barangTerbaru as $b)
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <div>
                <strong>{{ $b->kode_barang }}</strong><br>
                <small class="text-muted">{{ $b->nama_barang }}</small>
              </div>
              <span class="badge bg-label-primary rounded-pill">{{ $b->stok }}</span>
            </li>
          @empty
            <li class="list-group-item text-center text-muted">Belum ada barang</li>
          @endforelse
        </ul>
      </div>
    </div>
  </div>
</div>
@endsection
