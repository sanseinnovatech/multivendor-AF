@extends('central.layout')

@section('content')
  <div class="d-flex align-items-center justify-content-between mb-3">
    <div>
      <h2 class="h4 mb-1">Tambah Tenant</h2>
      <div class="text-muted small">Lengkapi koneksi database untuk vendor baru.</div>
    </div>
    <a href="{{ route('central.tenants.index') }}" class="btn btn-outline-secondary">
      &larr; Kembali
    </a>
  </div>

  @if ($errors->any())
    <div class="alert alert-danger">
      <div class="fw-semibold mb-1">Periksa input berikut:</div>
      <ul class="mb-0">
        @foreach ($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="card shadow-sm">
    <div class="card-body">
      <form method="POST" action="{{ route('central.tenants.store') }}">
        @csrf

        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Code <span class="text-danger">*</span></label>
            <input type="text" name="code" value="{{ old('code') }}" class="form-control" placeholder="mis. VDR001" required>
          </div>
          <div class="col-md-8">
            <label class="form-label">Name <span class="text-danger">*</span></label>
            <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="Nama Tenant" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">DB Host <span class="text-danger">*</span></label>
            <input type="text" name="db_host" value="{{ old('db_host', '127.0.0.1') }}" class="form-control" required>
          </div>
          <div class="col-md-2">
            <label class="form-label">DB Port <span class="text-danger">*</span></label>
            <input type="number" name="db_port" value="{{ old('db_port', 3306) }}" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">DB Name <span class="text-danger">*</span></label>
            <input type="text" name="db_database" value="{{ old('db_database') }}" class="form-control" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">DB Username <span class="text-danger">*</span></label>
            <input type="text" name="db_username" value="{{ old('db_username') }}" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">DB Password</label>
            <input type="password" name="db_password" class="form-control" placeholder="Opsional / isi jika perlu">
          </div>

          <div class="col-md-3">
            <div class="form-check mt-4">
              <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', 1) ? 'checked' : '' }}>
              <label class="form-check-label" for="is_active">Aktif</label>
            </div>
          </div>
        </div>

        <div class="d-flex gap-2 mt-4">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="{{ route('central.tenants.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
      </form>
    </div>
  </div>
@endsection
