@extends('template.app')

@section('content')
<div class="row">
  <div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <div>
            <h4 class="card-title">Kelola Kasir</h4>
            <p class="card-description">Daftar kasir yang terdaftar dalam sistem.</p>
          </div>
          <a href="{{ route('user.create') }}" class="btn btn-primary text-white btn-icon-text">
            <i class="ti-plus btn-icon-prepend"></i> Tambah Kasir
          </a>
        </div>
        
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

        <div class="table-responsive">
          <table class="table table-striped table-hover">
            <thead>
              <tr>
                <th style="width: 60px;">No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Tanggal Terdaftar</th>
                <th style="width: 250px; text-align: center;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse($users as $user)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td class="font-weight-bold text-dark">{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->created_at ? $user->created_at->format('d M Y H:i') : '-' }}</td>
                <td style="text-align: center;">
                  <a href="{{ route('user.show', $user->id) }}" class="btn btn-info btn-sm text-white">
                    <i class="ti-eye"></i> Detail
                  </a>
                  <a href="{{ route('user.edit', $user->id) }}" class="btn btn-warning btn-sm text-white">
                    <i class="ti-pencil"></i> Edit
                  </a>
                  @if(auth()->id() !== $user->id)
                    <form action="{{ route('user.destroy', $user->id) }}" method="POST" style="display:inline;">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus kasir ini?')">
                        <i class="ti-trash"></i> Hapus
                      </button>
                    </form>
                  @endif
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="5" class="text-center text-muted">Belum ada data kasir.</td>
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
