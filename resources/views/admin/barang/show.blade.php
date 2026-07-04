@extends('template.app')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-8 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">Detail Barang</h4>
        <p class="card-description">Informasi rinci mengenai barang/produk terpilih.</p>
        
        <div class="row">
          <div class="col-md-4 text-center mb-4">
            @if($barang->gambar)
              <img src="{{ asset('storage/' . $barang->gambar) }}" alt="{{ $barang->nama_barang }}" class="img-fluid rounded" style="max-height: 250px; object-fit: cover; border: 1px solid #ccc; padding: 5px;">
            @else
              <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 200px; border: 1px dashed #ccc;">
                <span class="text-muted">Tidak Ada Gambar</span>
              </div>
            @endif
          </div>
          
          <div class="col-md-8">
            <table class="table table-borderless">
              <tr>
                <th style="width: 150px; font-weight: bold;">Nama Barang</th>
                <td>: {{ $barang->nama_barang }}</td>
              </tr>
              <tr>
                <th style="font-weight: bold;">Kategori</th>
                <td>: <span class="badge" style="background-color: #e2e8f0 !important; color: #1e293b !important; border: 1px solid #cbd5e1 !important; font-weight: bold; font-size: 0.85rem;">{{ $barang->kategori->nama_kategori ?? '-' }}</span></td>
              </tr>
              <tr>
                <th style="font-weight: bold;">Harga Beli</th>
                <td>: Rp {{ number_format($barang->harga_beli, 0, ',', '.') }}</td>
              </tr>
              <tr>
                <th style="font-weight: bold;">Harga Jual</th>
                <td>: Rp {{ number_format($barang->harga_jual, 0, ',', '.') }}</td>
              </tr>
              <tr>
                <th style="font-weight: bold;">Sisa Stok</th>
                <td>: 
                  @if($barang->stok <= 5)
                    <span class="badge badge-danger">{{ $barang->stok }} unit (Stok Sedikit)</span>
                  @else
                    <span class="badge badge-success">{{ $barang->stok }} unit</span>
                  @endif
                </td>
              </tr>
              <tr>
                <th style="font-weight: bold;">Dibuat Pada</th>
                <td>: {{ $barang->created_at ? $barang->created_at->format('d M Y H:i') : '-' }}</td>
              </tr>
              <tr>
                <th style="font-weight: bold;">Terakhir Diupdate</th>
                <td>: {{ $barang->updated_at ? $barang->updated_at->format('d M Y H:i') : '-' }}</td>
              </tr>
            </table>
          </div>
        </div>
        
        <div class="mt-4 border-top pt-3">
          <a href="{{ route('barang.index') }}" class="btn btn-dark text-white">Kembali ke Daftar</a>
          <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-warning text-white">Edit</a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection