@extends('template.app')

@section('content')
<div class="row">
  <div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <div>
            <h4 class="card-title">Data Kategori Barang</h4>
            <p class="card-description">Kelola kategori produk yang terdaftar dalam sistem.</p>
          </div>
          <a href="{{ route('kategori.create') }}" class="btn btn-primary text-white btn-icon-text">
            <i class="ti-plus btn-icon-prepend"></i> Tambah Kategori
          </a>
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
                <th style="width: 80px;">No</th>
                <th>Nama Kategori</th>
                <th style="width: 250px; text-align: center;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse($kategoris as $kategori)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $kategori->nama_kategori }}</td>
                <td style="text-align: center;">
                  <a href="{{ route('kategori.show', $kategori->id) }}" class="btn btn-info btn-sm text-white">
                    <i class="ti-eye"></i> Detail
                  </a>
                  <a href="{{ route('kategori.edit', $kategori->id) }}" class="btn btn-warning btn-sm text-white">
                    <i class="ti-pencil"></i> Edit
                  </a>
                  <form action="{{ route('kategori.destroy', $kategori->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">
                      <i class="ti-trash"></i> Hapus
                    </button>
                  </form>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="3" class="text-center text-muted">Belum ada data kategori.</td>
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