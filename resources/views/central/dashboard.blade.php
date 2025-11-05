@extends('central.layout')

@section('content')
  {{-- Page title --}}
  @php
    // Kamu bisa set title/breadcrumb dinamis di partial pagetittle kalau perlu
    // atau biarkan seperti sekarang.
  @endphp

  {{-- Greeting --}}
  <div class="row mb-3">
    <div class="col-12">
      <div class="alert alert-light border d-flex align-items-center gap-2 justify-content-between" role="alert">
        <div class="d-flex align-items-center gap-2">
          <i class="ti ti-user-circle fs-4"></i>
          <div>
            <div class="fw-semibold">Halo, {{ auth('central')->user()->name }}</div>
            <div class="text-muted small">Kamu sedang login sebagai <b>Admin Pusat</b> (Database Central).</div>
          </div>
        </div>

        {{-- Logout button --}}
        <form method="POST" action="{{ route('central.logout') }}" class="m-0 p-0">
          @csrf
          <button type="submit" class="btn btn-sm btn-outline-danger">
            <i class="ti ti-logout"></i> Logout
          </button>
        </form>
      </div>
    </div>
  </div>

  {{-- Quick actions --}}
  <div class="row g-3">
    {{-- Kelola Tenant --}}
    <div class="col-md-6 col-xl-4">
      <a href="{{ route('central.tenants.index') }}" class="text-decoration-none">
        <div class="card shadow-sm h-100 hover-shadow">
          <div class="card-body d-flex align-items-start justify-content-between">
            <div>
              <div class="text-muted mb-1">Pengelolaan</div>
              <h5 class="mb-2">Tenant</h5>
              <p class="mb-0 text-muted small">Tambah, ubah, dan kelola koneksi database per vendor.</p>
            </div>
            <div class="display-6">🏷️</div>
          </div>
          <div class="card-footer bg-transparent border-0 pt-0">
            <span class="btn btn-outline-primary btn-sm">Kelola Tenant</span>
          </div>
        </div>
      </a>
    </div>

    {{-- Kelola User Central --}}
    <div class="col-md-6 col-xl-4">
      <a href="{{ route('central.users.index') }}" class="text-decoration-none">
        <div class="card shadow-sm h-100 hover-shadow">
          <div class="card-body d-flex align-items-start justify-content-between">
            <div>
              <div class="text-muted mb-1">Pengelolaan</div>
              <h5 class="mb-2">User (Central)</h5>
              <p class="mb-0 text-muted small">Kelola akun yang login di area pusat (DB central).</p>
            </div>
            <div class="display-6">👤</div>
          </div>
          <div class="card-footer bg-transparent border-0 pt-0">
            <span class="btn btn-outline-primary btn-sm">Kelola User</span>
          </div>
        </div>
      </a>
    </div>

    {{-- Kelola Role Central --}}
    <div class="col-md-6 col-xl-4">
      <a href="{{ route('central.roles.index') }}" class="text-decoration-none">
        <div class="card shadow-sm h-100 hover-shadow">
          <div class="card-body d-flex align-items-start justify-content-between">
            <div>
              <div class="text-muted mb-1">Pengelolaan</div>
              <h5 class="mb-2">Role (Central)</h5>
              <p class="mb-0 text-muted small">Atur peran & hak akses untuk area pusat.</p>
            </div>
            <div class="display-6">🛡️</div>
          </div>
          <div class="card-footer bg-transparent border-0 pt-0">
            <span class="btn btn-outline-primary btn-sm">Kelola Role</span>
          </div>
        </div>
      </a>
    </div>
  </div>

  {{-- Aksi lain --}}
  <div class="row g-3 mt-1">
    <div class="col-md-6 col-xl-4">
      <a href="{{ route('login.selector') }}" class="text-decoration-none">
        <div class="card shadow-sm h-100 hover-shadow">
          <div class="card-body d-flex align-items-start justify-content-between">
            <div>
              <div class="text-muted mb-1">Navigasi</div>
              <h5 class="mb-2">Masuk ke Vendor</h5>
              <p class="mb-0 text-muted small">Pilih tenant untuk membuka dashboard operasional.</p>
            </div>
            <div class="display-6">➡️</div>
          </div>
          <div class="card-footer bg-transparent border-0 pt-0">
            <span class="btn btn-outline-secondary btn-sm">Pilih Vendor</span>
          </div>
        </div>
      </a>
    </div>
  </div>
@endsection

@push('extraJS')
<script>
  // opsional
</script>
@endpush
