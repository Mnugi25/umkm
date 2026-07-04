@extends('template.app')

@section('content')
<div class="row">
  <div class="col-md-12 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">Laporan Penjualan</h4>
        <p class="card-description">Ringkasan transaksi penjualan toko.</p>

        @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
          </div>
        @endif

        @if(session('error'))
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
          </div>
        @endif

        <!-- Filter and Export Bar -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center pb-3 border-bottom mb-4 mt-3" style="gap: 15px;">
          <form action="{{ route('laporan.index') }}" method="GET" class="d-flex align-items-center flex-wrap" style="gap: 10px; margin-bottom: 0;">
            <div style="width: 150px;">
              <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate ?? '' }}" style="height: 34px; border-radius: 4px;">
            </div>
            <div class="text-muted font-weight-bold" style="font-size: 0.85rem;">s/d</div>
            <div style="width: 150px;">
              <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $endDate ?? '' }}" style="height: 34px; border-radius: 4px;">
            </div>
            <button type="submit" class="btn btn-primary btn-sm text-white" style="height: 34px; padding: 0 15px; border-radius: 4px; font-weight: bold;">
              <i class="ti-filter"></i> Filter
            </button>
            @if($startDate || $endDate)
              <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary btn-sm" style="height: 34px; padding: 5px 12px; display: inline-flex; align-items: center; border-radius: 4px;" title="Reset Filter">
                <i class="ti-reload"></i>
              </a>
            @endif
          </form>

          <div class="d-flex align-items-center">
            <!-- Button Export Excel -->
            <a href="{{ route('laporan.export', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-success btn-sm text-white font-weight-bold d-flex align-items-center" style="height: 34px; padding: 0 15px; border-radius: 4px;">
              <i class="ti-download" style="margin-right: 5px;"></i> Ekspor Excel
            </a>
          </div>
        </div>

        <div class="row mb-4 mt-3">
          <!-- Total Transaksi -->
          <div class="col-md-6 mb-3">
            <div class="p-3 bg-light rounded d-flex align-items-center justify-content-between" style="border: 1px solid #e5e7eb;">
              <div>
                <p class="text-muted mb-1 font-weight-bold">Total Transaksi</p>
                <h3 class="mb-0 text-primary font-weight-bold">{{ $transaksis->count() }}</h3>
              </div>
              <div class="bg-primary-opacity p-2 rounded">
                <i class="ti-receipt text-primary" style="font-size: 1.8rem;"></i>
              </div>
            </div>
          </div>
          <!-- Total Pendapatan -->
          <div class="col-md-6 mb-3">
            <div class="p-3 bg-light rounded d-flex align-items-center justify-content-between" style="border: 1px solid #e5e7eb;">
              <div>
                <p class="text-muted mb-1 font-weight-bold">Total Pendapatan</p>
                <h3 class="mb-0 text-success font-weight-bold">Rp {{ number_format($transaksis->sum('total_harga'), 0, ',', '.') }}</h3>
              </div>
              <div class="bg-success-opacity p-2 rounded">
                <i class="ti-wallet text-success" style="font-size: 1.8rem;"></i>
              </div>
            </div>
          </div>
        </div>

        <div class="table-responsive">
          <table class="table table-striped table-hover">
            <thead>
              <tr>
                <th style="width: 80px;">No</th>
                <th>Tanggal</th>
                <th>Kode Transaksi</th>
                <th>Kasir</th>
                <th>Total Pendapatan</th>
              </tr>
            </thead>
            <tbody>
              @forelse($transaksis as $transaksi)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $transaksi->created_at->format('d/m/Y H:i') }}</td>
                <td>
                  <span class="font-weight-bold text-dark">{{ $transaksi->kode_transaksi }}</span>
                </td>
                <td>
                  <span class="badge" style="background-color: #e2e8f0 !important; color: #1e293b !important; border: 1px solid #cbd5e1 !important; font-weight: bold;">
                    {{ $transaksi->user->name ?? 'Kasir Tidak Diketahui' }}
                  </span>
                </td>
                <td class="font-weight-bold text-success">
                  Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="5" class="text-center text-muted">Belum ada data transaksi.</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection