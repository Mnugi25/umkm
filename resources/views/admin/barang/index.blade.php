@extends('template.app')

@section('content')
<div class="row">
  <div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center pb-3 border-bottom mb-4" style="gap: 15px;">
          <div>
            <h4 class="card-title mb-1">Data Barang</h4>
            <p class="card-description mb-0">Kelola produk/barang yang terdaftar dalam sistem.</p>
          </div>
          
          <form action="{{ route('barang.index') }}" method="GET" class="d-flex align-items-center flex-wrap" style="gap: 10px; margin-bottom: 0;">
            <!-- Filter Kategori -->
            <div style="width: 160px;">
              <select name="kategori_id" class="form-control form-control-sm" onchange="this.form.submit()" style="height: 34px; line-height: 1.5; padding: 2px 8px; color: #495057; border-radius: 4px;">
                <option value="">-- Kategori --</option>
                @foreach($kategoris as $kategori)
                  <option value="{{ $kategori->id }}" {{ isset($kategori_id) && $kategori_id == $kategori->id ? 'selected' : '' }}>
                    {{ $kategori->nama_kategori }}
                  </option>
                @endforeach
              </select>
            </div>

            <!-- Input Cari dengan Button Addon -->
            <div style="width: 200px;">
              <div class="input-group">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari barang..." value="{{ $search ?? '' }}" style="height: 34px; border-radius: 4px 0 0 4px;">
                <div class="input-group-append">
                  <button class="btn btn-primary text-white btn-sm" type="submit" style="height: 34px; padding: 0 10px; border-radius: 0 4px 4px 0;">
                    <i class="ti-search"></i>
                  </button>
                </div>
              </div>
            </div>

            <!-- Reset Link (Hanya Tampil Jika Filter Aktif) -->
            @if(request('kategori_id') || request('search'))
              <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary btn-sm" style="height: 34px; padding: 5px 12px; display: inline-flex; align-items: center; border-radius: 4px;" title="Reset Filter">
                <i class="ti-reload"></i>
              </a>
            @endif
            
            <!-- Tombol Tambah Barang -->
            <a href="{{ route('barang.create') }}" class="btn btn-primary btn-sm text-white d-flex align-items-center" style="height: 34px; padding: 0 15px; font-weight: bold; border-radius: 4px;">
              <i class="ti-plus" style="margin-right: 5px;"></i> Tambah
            </a>
          </form>
        </div>

        @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
          </div>
        @endif

        <div class="table-responsive">
          <table class="table table-striped table-hover">
            <thead>
              <tr>
                <th style="width: 60px;">No</th>
                <th>Kategori</th>
                <th>Nama Barang</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>Stok</th>
                <th>Gambar</th>
                <th style="width: 250px; text-align: center;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse($barangs as $barang)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                  <span class="badge" style="background-color: #e2e8f0 !important; color: #1e293b !important; border: 1px solid #cbd5e1 !important; font-weight: bold; font-size: 0.85rem;">
                    {{ $barang->kategori->nama_kategori ?? '-' }}
                  </span>
                </td>
                <td class="font-weight-bold">{{ $barang->nama_barang }}</td>
                <td>Rp {{ number_format($barang->harga_beli, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($barang->harga_jual, 0, ',', '.') }}</td>
                <td>
                  @if($barang->stok <= 5)
                    <span class="badge badge-danger">{{ $barang->stok }}</span>
                  @else
                    <span class="badge badge-success">{{ $barang->stok }}</span>
                  @endif
                </td>
                <td>
                  @if($barang->gambar)
                    <img src="{{ asset('storage/' . $barang->gambar) }}" alt="Gambar" style="width: 50px; height: 50px; border-radius: 4px; object-fit: cover;">
                  @else
                    <span class="text-muted">-</span>
                  @endif
                </td>
                <td style="text-align: center;">
                  <a href="{{ route('barang.show', $barang->id) }}" class="btn btn-info btn-sm text-white">
                    <i class="ti-eye"></i> Detail
                  </a>
                  <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-warning btn-sm text-white">
                    <i class="ti-pencil"></i> Edit
                  </a>
                  <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus barang ini?')">
                      <i class="ti-trash"></i> Hapus
                    </button>
                  </form>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="8" class="text-center text-muted">Belum ada data barang.</td>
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