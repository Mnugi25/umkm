@extends('template.app')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-8 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">Edit Data Barang</h4>
        <p class="card-description">Perbarui informasi detail mengenai barang terpilih.</p>
        
        <form action="{{ route('barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data" class="forms-sample">
          @csrf
          @method('PUT')
          
          <div class="form-group">
            <label for="kategori_id">Pilih Kategori</label>
            <select class="form-control @error('kategori_id') is-invalid @enderror" id="kategori_id" name="kategori_id" required>
              @foreach($kategoris as $kategori)
                <option value="{{ $kategori->id }}" {{ old('kategori_id', $barang->kategori_id) == $kategori->id ? 'selected' : '' }}>
                  {{ $kategori->nama_kategori }}
                </option>
              @endforeach
            </select>
            @error('kategori_id')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="form-group">
            <label for="nama_barang">Nama Barang</label>
            <input type="text" class="form-control @error('nama_barang') is-invalid @enderror" id="nama_barang" name="nama_barang" placeholder="Nama Barang" value="{{ old('nama_barang', $barang->nama_barang) }}" required>
            @error('nama_barang')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="harga_beli">Harga Beli (Rp)</label>
                <input type="number" class="form-control @error('harga_beli') is-invalid @enderror" id="harga_beli" name="harga_beli" value="{{ old('harga_beli', $barang->harga_beli) }}" required>
                @error('harga_beli')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="harga_jual">Harga Jual (Rp)</label>
                <input type="number" class="form-control @error('harga_jual') is-invalid @enderror" id="harga_jual" name="harga_jual" value="{{ old('harga_jual', $barang->harga_jual) }}" required>
                @error('harga_jual')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <div class="form-group">
            <label for="stok">Stok</label>
            <input type="number" class="form-control @error('stok') is-invalid @enderror" id="stok" name="stok" value="{{ old('stok', $barang->stok) }}" required>
            @error('stok')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="form-group">
            <label>Gambar Barang</label>
            @if($barang->gambar)
              <div class="mb-3">
                <img src="{{ asset('storage/' . $barang->gambar) }}" alt="Gambar" style="width: 100px; height: 100px; object-fit: cover; border-radius: 4px; border: 1px solid #ccc;">
                <p class="text-muted"><small>Gambar saat ini</small></p>
              </div>
            @endif
            <input type="file" class="form-control @error('gambar') is-invalid @enderror" id="gambar" name="gambar">
            @error('gambar')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          
          <button type="submit" class="btn btn-primary me-2 text-white">Simpan Perubahan</button>
          <a href="{{ route('barang.index') }}" class="btn btn-dark text-white">Batal</a>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection