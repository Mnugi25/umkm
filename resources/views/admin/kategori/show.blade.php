@extends('template.app')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">Detail Kategori</h4>
        <p class="card-description">Informasi rinci mengenai kategori terpilih.</p>
        
        <table class="table table-borderless">
          <tr>
            <th style="width: 150px; font-weight: bold;">ID Kategori</th>
            <td>: {{ $kategori->id }}</td>
          </tr>
          <tr>
            <th style="font-weight: bold;">Nama Kategori</th>
            <td>: {{ $kategori->nama_kategori }}</td>
          </tr>
          <tr>
            <th style="font-weight: bold;">Dibuat Pada</th>
            <td>: {{ $kategori->created_at ? $kategori->created_at->format('d M Y H:i') : '-' }}</td>
          </tr>
          <tr>
            <th style="font-weight: bold;">Terakhir Diupdate</th>
            <td>: {{ $kategori->updated_at ? $kategori->updated_at->format('d M Y H:i') : '-' }}</td>
          </tr>
        </table>
        
        <div class="mt-4">
          <a href="{{ route('kategori.index') }}" class="btn btn-dark text-white">Kembali ke Daftar</a>
          <a href="{{ route('kategori.edit', $kategori->id) }}" class="btn btn-warning text-white">Edit</a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection