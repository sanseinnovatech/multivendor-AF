@php
  $isAdmin    = strtolower(auth()->user()->role->role ?? '') === 'admin';
  $selectedId = old('location_id', auth()->user()->location_id ?? null);
@endphp

{{-- ADD --}}
<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form action="{{ route('users.store', ['vendor'=>request()->route('vendor')]) }}" id="addForm" method="POST">
      @csrf
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Tambah User</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-lg-12 mb-3">
              <label for="name" class="form-label">Nama</label>
              <input type="text" name="name" id="name" class="form-control" required>
            </div>

            <div class="col-lg-6 mb-3">
              <label for="tgl_lahir" class="form-label">Tanggal Lahir</label>
              <input type="date" name="tgl_lahir" id="tgl_lahir" class="form-control" required>
            </div>

            <div class="col-lg-6 mb-3">
              <label for="nik" class="form-label">NIK</label>
              <input type="text" name="nik" id="nik" class="form-control only-number" required>
            </div>

            <div class="col-lg-6 mb-3">
              <label for="no_hp" class="form-label">No HP</label>
              <input type="text" name="no_hp" id="no_hp" class="form-control phone-number" required>
            </div>

            <div class="col-lg-6 mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" name="email" id="email" class="form-control" required>
            </div>

            <div class="col-lg-6 mb-3">
              <label for="username" class="form-label">Username</label>
              <input type="text" name="username" id="username" class="form-control" required>
            </div>

            <div class="col-lg-6 mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" name="password" id="password" class="form-control" minlength="8" required>
            </div>

            <div class="col-lg-6 mb-3">
              <label for="location" class="form-label">Lokasi</label>
              <select name="location_id" id="location" class="select2 form-control w-100 location" required>
                @if ($isAdmin)
                  @foreach ($location as $loc)
                    <option value="{{ $loc->id }}">{{ $loc->name }}</option>
                  @endforeach
                @else
                  <option value="{{ auth()->user()->location_id }}" selected>
                    {{ auth()->user()->location->name ?? '—' }}
                  </option>
                @endif
              </select>
            </div>

            <div class="col-lg-6 mb-3">
              <label for="roles" class="form-label">Roles</label>
              {{-- tampilkan SEMUA role yang dikirim controller --}}
              <select name="role_id" id="roles" class="select2 form-control w-100 roles" required>
                @forelse ($roles as $r)
                  <option value="{{ $r->id }}">{{ ucfirst($r->role) }}</option>
                @empty
                  <option value="" disabled>(Belum ada role di database)</option>
                @endforelse
              </select>
            </div>

          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </div>
    </form>
  </div>
</div>

{{-- EDIT --}}
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form action="#" method="POST" id="editForm">
      @csrf
      @method('PUT')
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Ubah User</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-lg-12 mb-3">
              <label for="name_edit" class="form-label">Nama</label>
              <input type="text" name="name" id="name_edit" class="form-control" required>
            </div>

            <div class="col-lg-6 mb-3">
              <label for="tgl_lahir_edit" class="form-label">Tanggal Lahir</label>
              <input type="date" name="tgl_lahir" id="tgl_lahir_edit" class="form-control" required>
            </div>

            <div class="col-lg-6 mb-3">
              <label for="nik_edit" class="form-label">NIK</label>
              <input type="text" name="nik" id="nik_edit" class="form-control only-number" required>
            </div>

            <div class="col-lg-6 mb-3">
              <label for="no_hp_edit" class="form-label">No HP</label>
              <input type="text" name="no_hp" id="no_hp_edit" class="form-control phone-number" required>
            </div>

            <div class="col-lg-6 mb-3">
              <label for="email_edit" class="form-label">Email</label>
              <input type="email" name="email" id="email_edit" class="form-control" required>
            </div>

            <div class="col-lg-6 mb-3">
              <label for="username_edit" class="form-label">Username</label>
              <input type="text" name="username" id="username_edit" class="form-control" required>
            </div>

            <div class="col-lg-6 mb-3">
              <label for="password_edit" class="form-label">Password</label>
              <input type="password" name="password" id="password_edit" class="form-control" minlength="8">
              <small class="text-muted">Kosongkan jika tidak ingin mengganti password.</small>
            </div>

            <div class="col-lg-6 mb-3">
              <label for="location_edit" class="form-label">Lokasi</label>
              <select name="location_id" id="location_edit" class="select2 location form-control w-100" required>
                @if ($isAdmin)
                  @foreach ($location as $loc)
                    <option value="{{ $loc->id }}">{{ $loc->name }}</option>
                  @endforeach
                @else
                  <option value="{{ auth()->user()->location_id }}" selected>
                    {{ auth()->user()->location->name ?? '—' }}
                  </option>
                @endif
              </select>
            </div>

            <div class="col-lg-6 mb-3">
              <label for="roles_edit" class="form-label">Roles</label>
              <select name="role_id" id="roles_edit" class="select2 roles form-control w-100" required>
                @forelse ($roles as $r)
                  <option value="{{ $r->id }}">{{ ucfirst($r->role) }}</option>
                @empty
                  <option value="" disabled>(Belum ada role di database)</option>
                @endforelse
              </select>
            </div>

          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </div>
    </form>
  </div>
</div>
