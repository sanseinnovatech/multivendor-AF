@extends('central.layout')

@section('content')
  <div class="d-flex align-items-center justify-content-between mb-3">
    <div>
      <h2 class="h4 mb-1">Edit Tenant</h2>
      <div class="text-muted small">Perbarui informasi koneksi database tenant.</div>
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
      <form method="POST" action="{{ route('central.tenants.update', $tenant) }}">
        @csrf
        @method('PUT')

        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Code <span class="text-danger">*</span></label>
            <input type="text" name="code" value="{{ old('code', $tenant->code) }}" class="form-control" required>
          </div>
          <div class="col-md-8">
            <label class="form-label">Name <span class="text-danger">*</span></label>
            <input type="text" name="name" value="{{ old('name', $tenant->name) }}" class="form-control" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">DB Host <span class="text-danger">*</span></label>
            <input type="text" name="db_host" value="{{ old('db_host', $tenant->db_host) }}" class="form-control" required>
          </div>
          <div class="col-md-2">
            <label class="form-label">DB Port <span class="text-danger">*</span></label>
            <input type="number" name="db_port" value="{{ old('db_port', $tenant->db_port) }}" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">DB Name <span class="text-danger">*</span></label>
            <input type="text" name="db_database" value="{{ old('db_database', $tenant->db_database) }}" class="form-control" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">DB Username <span class="text-danger">*</span></label>
            <input type="text" name="db_username" value="{{ old('db_username', $tenant->db_username) }}" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">DB Password</label>
            <input type="password" name="db_password" class="form-control" placeholder="(biarkan kosong jika tidak diubah)">
            <div class="form-text">Kosongkan jika tidak ingin mengganti password DB.</div>
          </div>

          <div class="col-md-3">
            <div class="form-check mt-4">
              <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $tenant->is_active) ? 'checked' : '' }}>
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
