@extends('template.app')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">Detail Kasir</h4>
        <p class="card-description">Informasi rinci mengenai kasir terpilih.</p>
        
        <table class="table table-borderless">
          <tr>
            <th style="width: 150px; font-weight: bold;">ID Kasir</th>
            <td>: {{ $user->id }}</td>
          </tr>
          <tr>
            <th style="font-weight: bold;">Nama Lengkap</th>
            <td>: {{ $user->name }}</td>
          </tr>
          <tr>
            <th style="font-weight: bold;">Alamat Email</th>
            <td>: {{ $user->email }}</td>
          </tr>
          <tr>
            <th style="font-weight: bold;">Role / Peran</th>
            <td>: 
              <span class="badge" style="background-color: #52B44F !important; color: #ffffff !important; font-weight: bold; font-size: 0.85rem; border-radius: 4px; padding: 4px 8px;">Kasir</span>
            </td>
          </tr>
          <tr>
            <th style="font-weight: bold;">Dibuat Pada</th>
            <td>: {{ $user->created_at ? $user->created_at->format('d M Y H:i') : '-' }}</td>
          </tr>
          <tr>
            <th style="font-weight: bold;">Terakhir Diupdate</th>
            <td>: {{ $user->updated_at ? $user->updated_at->format('d M Y H:i') : '-' }}</td>
          </tr>
        </table>
        
        <div class="mt-4">
          <a href="{{ route('user.index') }}" class="btn btn-dark text-white">Kembali ke Daftar</a>
          <a href="{{ route('user.edit', $user->id) }}" class="btn btn-warning text-white">Edit</a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
