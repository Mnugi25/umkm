@extends('template.app')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-8 grid-margin stretch-card">
    <div class="card shadow-sm" style="border: 1px solid #e5e7eb; border-radius: 8px;">
      <div class="card-body">
        <h4 class="card-title text-dark font-weight-bold mb-1">
          <i class="ti-user text-primary me-2"></i> Edit Profil Anda
        </h4>
        <p class="card-description text-muted mb-4">Perbarui informasi akun personal Anda di bawah ini.</p>

        @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 6px;">
            <i class="ti-check me-2"></i> {{ session('success') }}
          </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" class="forms-sample">
          @csrf
          @method('PUT')

          <div class="form-group mb-3">
            <label for="name" class="font-weight-bold text-dark mb-1">Nama Lengkap</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required placeholder="Masukkan nama lengkap">
            @error('name')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="form-group mb-3">
            <label for="email" class="font-weight-bold text-dark mb-1">Alamat Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required placeholder="Masukkan alamat email">
            @error('email')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="border-top pt-3 mt-4">
            <h5 class="text-dark font-weight-bold mb-2">Ubah Password (Opsional)</h5>
            <p class="text-muted small mb-3">Biarkan kolom di bawah ini kosong jika Anda tidak ingin mengganti password Anda.</p>
          </div>

          <div class="row">
            <div class="col-md-6 form-group mb-3">
              <label for="password" class="font-weight-bold text-dark mb-1">Password Baru</label>
              <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Minimal 5 karakter">
              @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-md-6 form-group mb-3">
              <label for="password_confirmation" class="font-weight-bold text-dark mb-1">Konfirmasi Password Baru</label>
              <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password baru">
            </div>
          </div>

          <div class="mt-4">
            <button type="submit" class="btn btn-primary text-white me-2" style="font-weight: bold; border-radius: 4px; padding: 10px 24px;">Simpan Perubahan</button>
            <a href="{{ route('dashboard') }}" class="btn btn-dark text-white" style="font-weight: bold; border-radius: 4px; padding: 10px 24px;">Batal</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
