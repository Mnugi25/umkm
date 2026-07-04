@extends('template.app')

@section('content')
<div class="row">
  <div class="col-sm-12">
    <div class="home-tab">
      <!-- Title Block -->
      <div class="d-sm-flex align-items-center justify-content-between border-bottom pb-3 mb-4">
        <div>
          <h2 class="welcome-text" style="font-size: 1.5rem; font-weight: 700; color: #1F3BB3;">Dashboard Utama</h2>
          <p class="welcome-sub-text text-muted mb-0">Ringkasan aktivitas operasional retail Anda.</p>
        </div>
      </div>

      <!-- Stats Cards (Theme White, Blue, & Black Style) -->
      <div class="row">
        <!-- Pendapatan -->
        <div class="col-xl col-lg-4 col-md-6 col-sm-6 grid-margin stretch-card">
          <div class="card card-rounded shadow-sm" style="border: 1px solid #e5e7eb; background-color: #ffffff;">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <p class="mb-0 font-weight-bold" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b;">Total Pendapatan</p>
                <div class="d-flex align-items-center justify-content-center rounded-circle shadow-sm" style="width: 40px; height: 40px; background-color: #e8eaf6;">
                  <i class="ti-wallet" style="font-size: 1.2rem; font-weight: bold; color: #1F3BB3;"></i>
                </div>
              </div>
              <h3 class="mb-0 font-weight-bold text-dark">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
              @if($persentasePerubahan >= 0)
              <p class="mt-2 mb-0" style="font-size: 0.75rem; color: #1F3BB3; font-weight: bold;">
                <i class="ti-arrow-up"></i> +{{ number_format($persentasePerubahan, 1, ',', '.') }}% <span class="text-muted font-weight-normal">dari bulan lalu</span>
              </p>
              @else
              <p class="mt-2 mb-0" style="font-size: 0.75rem; color: #1e293b; font-weight: bold;">
                <i class="ti-arrow-down"></i> {{ number_format($persentasePerubahan, 1, ',', '.') }}% <span class="text-muted font-weight-normal">dari bulan lalu</span>
              </p>
              @endif
            </div>
          </div>
        </div>

        <!-- Total Transaksi -->
        <div class="col-xl col-lg-4 col-md-6 col-sm-6 grid-margin stretch-card">
          <div class="card card-rounded shadow-sm" style="border: 1px solid #e5e7eb; background-color: #ffffff;">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <p class="mb-0 font-weight-bold" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b;">Total Transaksi</p>
                <div class="d-flex align-items-center justify-content-center rounded-circle shadow-sm" style="width: 40px; height: 40px; background-color: #f1f5f9;">
                  <i class="ti-receipt" style="font-size: 1.2rem; font-weight: bold; color: #1e293b;"></i>
                </div>
              </div>
              <h3 class="mb-0 font-weight-bold text-dark">{{ $totalTransaksi }}</h3>
              <p class="mt-2 mb-0" style="font-size: 0.75rem; color: #64748b; font-weight: bold;"><i class="ti-check"></i> Transaksi Berhasil</p>
            </div>
          </div>
        </div>

        <!-- Total Barang -->
        <div class="col-xl col-lg-4 col-md-6 col-sm-6 grid-margin stretch-card">
          <div class="card card-rounded shadow-sm" style="border: 1px solid #e5e7eb; background-color: #ffffff;">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <p class="mb-0 font-weight-bold" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b;">Data Barang</p>
                <div class="d-flex align-items-center justify-content-center rounded-circle shadow-sm" style="width: 40px; height: 40px; background-color: #e8eaf6;">
                  <i class="ti-package" style="font-size: 1.2rem; font-weight: bold; color: #1F3BB3;"></i>
                </div>
              </div>
              <h3 class="mb-0 font-weight-bold text-dark">{{ $totalBarang }}</h3>
              <p class="mt-2 mb-0" style="font-size: 0.75rem; color: #1F3BB3; font-weight: bold;"><i class="ti-package"></i> Jenis Produk</p>
            </div>
          </div>
        </div>

        <!-- Total Kategori -->
        <div class="col-xl col-lg-4 col-md-6 col-sm-6 grid-margin stretch-card">
          <div class="card card-rounded shadow-sm" style="border: 1px solid #e5e7eb; background-color: #ffffff;">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <p class="mb-0 font-weight-bold" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b;">Kategori Barang</p>
                <div class="d-flex align-items-center justify-content-center rounded-circle shadow-sm" style="width: 40px; height: 40px; background-color: #f1f5f9;">
                  <i class="ti-tag" style="font-size: 1.2rem; font-weight: bold; color: #1e293b;"></i>
                </div>
              </div>
              <h3 class="mb-0 font-weight-bold text-dark">{{ $totalKategori }}</h3>
              <p class="mt-2 mb-0" style="font-size: 0.75rem; color: #64748b; font-weight: bold;"><i class="ti-tag"></i> Kelompok Produk</p>
            </div>
          </div>
        </div>

        <!-- Stok Menipis -->
        <div class="col-xl col-lg-4 col-md-6 col-sm-6 grid-margin stretch-card">
          <div class="card card-rounded shadow-sm" style="border: 1px solid #e5e7eb; background-color: #ffffff;">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <p class="mb-0 font-weight-bold" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b;">Stok Menipis</p>
                <div class="d-flex align-items-center justify-content-center rounded-circle shadow-sm low-stock-icon-bg" style="width: 40px; height: 40px; background-color: #fde8e8;">
                  <i class="ti-alert" style="font-size: 1.2rem; font-weight: bold; color: #dc2626;"></i>
                </div>
              </div>
              <h3 class="mb-0 font-weight-bold text-dark">{{ $totalStokMenipis }}</h3>
              <p class="mt-2 mb-0" style="font-size: 0.75rem; color: #dc2626; font-weight: bold;"><i class="ti-alert"></i> Produk Butuh Restock</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Grafik Penjualan (Premium White Card) -->
      <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
          <div class="card card-rounded" style="border: 1px solid #edf2f7; background-color: #ffffff; box-shadow: 0 4px 15px rgba(0,0,0,0.03); overflow: hidden;">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="background-color: #ffffff; border-bottom: 1px solid #edf2f7; padding: 15px 20px; gap: 10px;">
              <div class="d-flex align-items-center">
                <span style="display: inline-block; width: 4px; height: 18px; background-color: #1F3BB3; border-radius: 2px; margin-right: 10px;"></span>
                <div>
                  <h4 class="card-title text-dark font-weight-bold mb-0" style="margin-bottom: 0; font-size: 1rem;">
                    Grafik Penjualan
                  </h4>
                  <p class="text-muted mb-0" style="font-size: 0.75rem;">Total pendapatan dari transaksi penjualan berdasarkan periode.</p>
                </div>
              </div>
              
              <form action="{{ route('dashboard') }}" method="GET" id="chartFilterForm" style="margin-bottom: 0;">
                <div class="btn-group" role="group" aria-label="Chart Filter">
                  <button type="submit" name="chart_filter" value="7_days" 
                    class="btn btn-sm" 
                    style="padding: 6px 12px; font-weight: bold; border-radius: 4px 0 0 4px; 
                    {{ $chartFilter == '7_days' ? 'background-color: #1F3BB3 !important; color: #ffffff !important; border: 1px solid #1F3BB3 !important;' : 'background-color: #ffffff !important; color: #4a5568 !important; border: 1px solid #cbd5e1 !important;' }}">
                    7 Hari
                  </button>
                  <button type="submit" name="chart_filter" value="1_month" 
                    class="btn btn-sm" 
                    style="padding: 6px 12px; font-weight: bold; border-radius: 0; 
                    {{ $chartFilter == '1_month' ? 'background-color: #1F3BB3 !important; color: #ffffff !important; border: 1px solid #1F3BB3 !important;' : 'background-color: #ffffff !important; color: #4a5568 !important; border: 1px solid #cbd5e1 !important;' }}">
                    1 Bulan
                  </button>
                  <button type="submit" name="chart_filter" value="3_months" 
                    class="btn btn-sm" 
                    style="padding: 6px 12px; font-weight: bold; border-radius: 0; 
                    {{ $chartFilter == '3_months' ? 'background-color: #1F3BB3 !important; color: #ffffff !important; border: 1px solid #1F3BB3 !important;' : 'background-color: #ffffff !important; color: #4a5568 !important; border: 1px solid #cbd5e1 !important;' }}">
                    3 Bulan
                  </button>
                  <button type="submit" name="chart_filter" value="1_year" 
                    class="btn btn-sm" 
                    style="padding: 6px 12px; font-weight: bold; border-radius: 0 4px 4px 0; 
                    {{ $chartFilter == '1_year' ? 'background-color: #1F3BB3 !important; color: #ffffff !important; border: 1px solid #1F3BB3 !important;' : 'background-color: #ffffff !important; color: #4a5568 !important; border: 1px solid #cbd5e1 !important;' }}">
                    1 Tahun
                  </button>
                </div>
              </form>
            </div>
            
            <div class="card-body" style="padding: 20px; background-color: #ffffff;">
              <div class="chart-container" style="position: relative; height:300px;">
                <canvas id="salesChart"></canvas>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Baris Detail: Ringkasan Kategori, Kinerja Kasir, & Transaksi Terbaru (Jejer 3) -->
      <div class="row mt-2">
        
        <!-- Ringkasan Kategori -->
        <div class="col-lg-4 col-md-6 grid-margin stretch-card">
          <div class="card card-rounded" style="border: 1px solid #edf2f7; background-color: #ffffff; box-shadow: 0 4px 15px rgba(0,0,0,0.03); overflow: hidden; width: 100%;">
            <div class="card-header d-flex align-items-center" style="background-color: #ffffff; border-bottom: 1px solid #edf2f7; padding: 12px 15px;">
              <span style="display: inline-block; width: 4px; height: 16px; background-color: #1F3BB3; border-radius: 2px; margin-right: 8px;"></span>
              <div>
                <h4 class="card-title text-dark font-weight-bold mb-0" style="margin-bottom: 0; font-size: 0.95rem;">
                  Kategori
                </h4>
                <p class="text-muted mb-0" style="font-size: 0.7rem;">Variasi & stok per kategori.</p>
              </div>
            </div>
            <div class="card-body" style="padding: 15px; background-color: #ffffff;">
              <div class="table-responsive" style="max-height: 220px; overflow-y: auto;">
                <table class="table table-hover" style="font-size: 0.8rem;">
                  <thead style="background-color: #f8fafc; border-bottom: 1px solid #cbd5e1;">
                    <tr>
                      <th style="color: #1e293b; font-weight: bold; padding: 8px;">Kategori</th>
                      <th class="text-center" style="color: #1e293b; font-weight: bold; padding: 8px;">Produk</th>
                      <th class="text-center" style="color: #1e293b; font-weight: bold; padding: 8px;">Stok</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse($kategoriSummary as $summary)
                    <tr>
                      <td class="font-weight-bold text-dark" style="padding: 8px;">{{ $summary->kategori->nama_kategori ?? 'Umum' }}</td>
                      <td class="text-center" style="padding: 8px;">
                        <span class="badge badge-info font-weight-bold" style="background-color: #e8eaf6 !important; color: #1F3BB3 !important; border: 1px solid #c5cae9 !important; font-size: 0.7rem; padding: 3px 5px;">{{ $summary->total_produk }}</span>
                      </td>
                      <td class="text-center" style="padding: 8px;">
                        <span class="badge badge-dark font-weight-bold" style="font-size: 0.7rem; padding: 3px 5px;">{{ $summary->total_stok ?? 0 }}</span>
                      </td>
                    </tr>
                    @empty
                    <tr>
                      <td colspan="3" class="text-center text-muted py-3">Belum ada data.</td>
                    </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

        <!-- Kinerja Kasir -->
        <div class="col-lg-4 col-md-6 grid-margin stretch-card">
          <div class="card card-rounded" style="border: 1px solid #edf2f7; background-color: #ffffff; box-shadow: 0 4px 15px rgba(0,0,0,0.03); overflow: hidden; width: 100%;">
            <div class="card-header d-flex align-items-center" style="background-color: #ffffff; border-bottom: 1px solid #edf2f7; padding: 12px 15px;">
              <span style="display: inline-block; width: 4px; height: 16px; background-color: #1F3BB3; border-radius: 2px; margin-right: 8px;"></span>
              <div>
                <h4 class="card-title text-dark font-weight-bold mb-0" style="margin-bottom: 0; font-size: 0.95rem;">
                  Kinerja Kasir
                </h4>
                <p class="text-muted mb-0" style="font-size: 0.7rem;">Peringkat sales kasir.</p>
              </div>
            </div>
            <div class="card-body" style="padding: 15px; background-color: #ffffff;">
              <div class="table-responsive" style="max-height: 220px; overflow-y: auto;">
                <table class="table table-hover" style="font-size: 0.8rem;">
                  <thead style="background-color: #f8fafc; border-bottom: 1px solid #cbd5e1;">
                    <tr>
                      <th style="color: #1e293b; font-weight: bold; padding: 8px;">Nama</th>
                      <th class="text-center" style="color: #1e293b; font-weight: bold; padding: 8px;">Trx</th>
                      <th class="text-end" style="color: #1e293b; font-weight: bold; padding: 8px;">Total</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse($kinerjaKasir as $kasir)
                    <tr>
                      <td class="font-weight-bold text-dark" style="padding: 8px;">{{ $kasir->user->name ?? 'Kasir' }}</td>
                      <td class="text-center" style="padding: 8px;">
                        <span class="badge badge-primary font-weight-bold text-white" style="font-size: 0.7rem; padding: 3px 5px;">{{ $kasir->total_transaksi }}</span>
                      </td>
                      <td class="text-end font-weight-bold text-success" style="padding: 8px; font-size: 0.75rem;">
                        Rp {{ number_format($kasir->total_nominal, 0, ',', '.') }}
                      </td>
                    </tr>
                    @empty
                    <tr>
                      <td colspan="3" class="text-center text-muted py-3">Belum ada data.</td>
                    </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

        <!-- Transaksi Penjualan Terbaru -->
        <div class="col-lg-4 col-md-12 grid-margin stretch-card">
          <div class="card card-rounded" style="border: 1px solid #edf2f7; background-color: #ffffff; box-shadow: 0 4px 15px rgba(0,0,0,0.03); overflow: hidden; width: 100%;">
            <div class="card-header d-flex align-items-center" style="background-color: #ffffff; border-bottom: 1px solid #edf2f7; padding: 12px 15px;">
              <span style="display: inline-block; width: 4px; height: 16px; background-color: #1F3BB3; border-radius: 2px; margin-right: 8px;"></span>
              <div>
                <h4 class="card-title text-dark font-weight-bold mb-0" style="margin-bottom: 0; font-size: 0.95rem;">
                  Transaksi Terbaru
                </h4>
                <p class="text-muted mb-0" style="font-size: 0.7rem;">5 riwayat transaksi terakhir.</p>
              </div>
            </div>
            <div class="card-body" style="padding: 15px; background-color: #ffffff;">
              <div class="table-responsive" style="max-height: 220px; overflow-y: auto;">
                <table class="table table-striped table-hover" style="font-size: 0.8rem;">
                  <thead style="background-color: #f8fafc; border-bottom: 1px solid #cbd5e1;">
                    <tr>
                      <th style="color: #1e293b; font-weight: bold; padding: 8px;">Waktu</th>
                      <th style="color: #1e293b; font-weight: bold; padding: 8px;">Kode</th>
                      <th class="text-end" style="color: #1e293b; font-weight: bold; padding: 8px;">Total</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse($transaksiTerbaru as $transaksi)
                    <tr>
                      <td style="padding: 8px;">{{ $transaksi->created_at->format('d/m H:i') }}</td>
                      <td class="font-weight-bold text-dark" style="padding: 8px;">{{ $transaksi->kode_transaksi }}</td>
                      <td class="text-end font-weight-bold text-success" style="padding: 8px; font-size: 0.75rem;">
                        Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                      </td>
                    </tr>
                    @empty
                    <tr>
                      <td colspan="3" class="text-center text-muted py-3">Belum ada transaksi.</td>
                    </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

      </div>

    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  document.addEventListener("DOMContentLoaded", function() {
    const isDark = localStorage.getItem('theme') === 'dark';
    const textColor = isDark ? '#94a3b8' : '#6c757d';
    const gridColor = isDark ? 'rgba(255, 255, 255, 0.05)' : '#f3f3f3';

    var ctx = document.getElementById('salesChart').getContext('2d');
    var salesChart = new Chart(ctx, {
      type: 'line',
      data: {
        labels: {!! json_encode($salesData['labels']) !!},
        datasets: [{
          label: 'Pendapatan Harian (Rp)',
          data: {!! json_encode($salesData['data']) !!},
          backgroundColor: 'rgba(31, 59, 179, 0.05)',
          borderColor: 'rgba(31, 59, 179, 1)',
          borderWidth: 2,
          pointBackgroundColor: 'rgba(31, 59, 179, 1)',
          pointBorderColor: '#fff',
          pointRadius: 4,
          tension: 0.2,
          fill: true
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        legend: {
          display: false
        },
        scales: {
          xAxes: [{
            gridLines: {
              display: false,
              drawBorder: false
            },
            ticks: {
              fontColor: textColor,
              fontSize: 11
            }
          }],
          yAxes: [{
            gridLines: {
              color: gridColor,
              drawBorder: false
            },
            ticks: {
              beginAtZero: true,
              fontColor: textColor,
              fontSize: 11,
              callback: function(value, index, values) {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
              }
            }
          }]
        },
        tooltips: {
          backgroundColor: '#1f2937',
          titleFontColor: '#fff',
          bodyFontColor: '#fff',
          cornerRadius: 4,
          callbacks: {
            label: function(tooltipItem, data) {
              return ' Pendapatan: Rp ' + new Intl.NumberFormat('id-ID').format(tooltipItem.yLabel);
            }
          }
        }
      }
    });
    window.salesChart = salesChart;
  });
</script>
@endpush
