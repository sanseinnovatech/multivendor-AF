@extends('central.layout')

@section('content')
  <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-2 mb-4">
    <div>
      <h2 class="h4 mb-1">Daftar Tenant</h2>
      <div class="text-muted small">Kelola koneksi database per vendor & status aktifnya.</div>
    </div>

    <div class="d-flex align-items-center gap-2">
      <form method="GET" class="d-none d-md-flex align-items-center gap-2">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm"
               placeholder="Cari code / name / DB…"
               style="width: 16rem;">
        @if(request('q'))
          <a href="{{ route('central.tenants.index') }}" class="btn btn-link btn-sm text-decoration-none">Reset</a>
        @endif
      </form>

      <a href="{{ route('central.tenants.create') }}" class="btn btn-primary d-inline-flex align-items-center">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
             class="bi bi-plus-lg me-2" viewBox="0 0 16 16">
          <path d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2"/>
        </svg>
        Tambah Tenant
      </a>
    </div>
  </div>

  @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <div class="card shadow-sm">
    @if($tenants->count())
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th style="min-width: 120px;">Code</th>
              <th>Name</th>
              <th>Database</th>
              <th>Active</th>
              <th class="text-end" style="width: 200px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($tenants as $t)
              <tr>
                <td>
                  <div class="fw-semibold">{{ $t->code }}</div>
                  <div class="text-muted small">ID: {{ $t->id }}</div>
                </td>
                <td class="fw-medium">{{ $t->name }}</td>
                <td>
                  <div>{{ $t->db_database }}</div>
                  <div class="text-muted small">Host: {{ $t->db_host ?? 'localhost' }}</div>
                </td>
                <td>
                  @if($t->is_active)
                    <span class="badge bg-success rounded-pill">Aktif</span>
                  @else
                    <span class="badge bg-danger rounded-pill">Tidak</span>
                  @endif
                </td>
                <td class="text-end">
                  <div class="btn-group" role="group" aria-label="Aksi">
                    <a href="{{ route('central.tenants.edit', $t) }}" class="btn btn-outline-secondary btn-sm">
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor"
                           class="bi bi-pencil-square me-1" viewBox="0 0 16 16">
                        <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0z"/>
                        <path d="M13.5 3.207 6 10.707V13h2.293l7.5-7.5-2.293-2.293z"/>
                        <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h9A1.5 1.5 0 0 0 13 13.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5v-9A.5.5 0 0 1 2.5 4H8a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 4.5z"/>
                      </svg>
                      Edit
                    </a>

                    <form class="d-inline" method="POST"
                          action="{{ route('central.tenants.destroy', $t) }}"
                          onsubmit="return confirm('Hapus tenant {{ $t->name }}?')">
                      @csrf @method('DELETE')
                      <button type="submit" class="btn btn-outline-danger btn-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor"
                             class="bi bi-trash me-1" viewBox="0 0 16 16">
                          <path d="M5.5 5.5A.5.5 0 0 1 6 5h4a.5.5 0 0 1 .5.5v7A1.5 1.5 0 0 1 9 14H7A1.5 1.5 0 0 1 5.5 13V5.5z"/>
                          <path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1 0-2H5h6h2.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3a.5.5 0 0 0 0 1H5h6h2.5a.5.5 0 0 0 0-1H11H5H2.5z"/>
                        </svg>
                        Hapus
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="card-footer bg-white">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-2">
          <div class="text-muted small">
            Menampilkan
            <span class="fw-semibold">{{ $tenants->firstItem() }}</span>
            – <span class="fw-semibold">{{ $tenants->lastItem() }}</span>
            dari <span class="fw-semibold">{{ $tenants->total() }}</span> tenant
          </div>
          <div>

            {{ $tenants->onEachSide(1)->links('pagination::bootstrap-5') }}
          </div>
        </div>
      </div>
    @else

      <div class="card-body text-center py-5">
        <div class="mx-auto mb-3 d-inline-flex justify-content-center align-items-center rounded-circle bg-primary bg-opacity-10"
             style="width:64px;height:64px;">
          <span class="fs-4">🏷️</span>
        </div>
        <h5 class="mb-1">Belum ada tenant</h5>
        <p class="text-muted small mb-3">Mulai dengan menambah tenant untuk menghubungkan database per vendor.</p>
        <a href="{{ route('central.tenants.create') }}" class="btn btn-primary">
          Tambah Tenant
        </a>
      </div>
    @endif
  </div>
@endsection
