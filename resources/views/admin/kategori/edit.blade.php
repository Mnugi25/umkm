@extends('template.app')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">Edit Data Kategori</h4>
        <p class="card-description">Perbarui nama kategori terpilih.</p>
        
        <form action="{{ route('kategori.update', $kategori->id) }}" method="POST" class="forms-sample">
          @csrf
          @method('PUT')
          <div class="form-group">
            <label for="nama_kategori">Nama Kategori</label>
            <input type="text" class="form-control @error('nama_kategori') is-invalid @enderror" id="nama_kategori" name="nama_kategori" placeholder="Nama Kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}" required>
            @error('nama_kategori')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          
          <button type="submit" class="btn btn-primary me-2 text-white">Simpan Perubahan</button>
          <a href="{{ route('kategori.index') }}" class="btn btn-dark text-white">Batal</a>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection