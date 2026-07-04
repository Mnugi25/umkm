@extends('template.app')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-8 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">Edit Data Kasir</h4>
        <p class="card-description">Perbarui informasi detail mengenai kasir terpilih.</p>
        
        <form action="{{ route('user.update', $user->id) }}" method="POST" class="forms-sample">
          @csrf
          @method('PUT')
          
          <div class="form-group">
            <label for="name">Nama Lengkap</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Nama Lengkap" value="{{ old('name', $user->name) }}" required>
            @error('name')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="form-group">
            <label for="email">Alamat Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" placeholder="email@domain.com" value="{{ old('email', $user->email) }}" required>
            @error('email')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <hr class="my-4">
          <p class="text-warning font-weight-bold"><small>Biarkan kolom di bawah ini kosong jika Anda tidak ingin mengganti password.</small></p>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="password">Password Baru</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Minimal 6 karakter">
                @error('password')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password Baru</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password baru">
              </div>
            </div>
          </div>
          
          <button type="submit" class="btn btn-primary me-2 text-white">Simpan Perubahan</button>
          <a href="{{ route('user.index') }}" class="btn btn-dark text-white">Batal</a>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
