@extends('template.master')

@section('content')
  @php
    // Ambil segmen vendor aktif dari URL /{vendor}/...
    $vendor = request()->route('vendor');
  @endphp

  @if ($canCreate)
    <x-primary-button class="mb-4" id="btn-tambah-lokasi">Add Location</x-primary-button>
  @endif

  <nav>
    <div class="nav nav-tabs" id="nav-tab" role="tablist">
      <button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home" type="button"
              role="tab" aria-controls="nav-home" aria-selected="true">Lokasi Aktif</button>
      <button class="nav-link" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile" type="button"
              role="tab" aria-controls="nav-profile" aria-selected="false">Lokasi Hapus</button>
    </div>
  </nav>

  <div class="tab-content" id="nav-tabContent">
    <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
      <div class="card">
        <div class="card-body">
          <table id="activeTable" class="table table-striped data-table">
            <thead>
              <tr>
                <th>No</th>
                <th>Name</th>
                <th width="120">Action</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
      <div class="card">
        <div class="card-body">
          <table id="trashTable" class="table table-striped data-table">
            <thead>
              <tr>
                <th>No</th>
                <th>Name</th>
                <th width="140">Action</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  {{-- Modal Tambah --}}
  <div class="modal fade" id="modalTambahlokasi" tabindex="-1" aria-labelledby="modalTambahLokasiLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <form id="form-tambah-lokasi" method="POST">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title" id="modalTambahLokasiLabel">Tambah Lokasi</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label for="location-name" class="form-label">Nama Lokasi</label>
              <input type="text" class="form-control @error('name') is-invalid @enderror" id="location-name"
                     name="name" value="{{ old('name') }}" required>
              @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
            <button type="submit" id="submit-tambah" class="btn btn-primary">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  {{-- Modal Edit --}}
  <div class="modal fade" id="modalEditlokasi" tabindex="-1" aria-labelledby="modalEditLokasiLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <form id="form-edit-lokasi" method="POST">
          @csrf
          @method('PUT')
          <div class="modal-header">
            <h5 class="modal-title" id="modalEditLokasiLabel">Ubah Lokasi</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" id="edit-id">
            <div class="mb-3">
              <label for="edit-name" class="form-label">Nama Lokasi</label>
              <input type="text" class="form-control" id="edit-name" name="name" required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
            <button type="submit" id="submit-edit" class="btn btn-primary">Update</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@push('extraJS')
<script>
  // ==== KONSTANTA ROUTE (perhatikan parameter {vendor}) ====
  const ROUTE_INDEX   = @json(route('locations.index',  ['vendor' => $vendor]));
  const ROUTE_STORE   = @json(route('locations.store',  ['vendor' => $vendor]));
  // resource param default = 'location', bukan 'id'
  const ROUTE_UPDATE  = @json(route('locations.update', ['vendor' => $vendor, 'location' => '__ID__']));
  const ROUTE_DESTROY = @json(route('locations.destroy', ['vendor' => $vendor, 'location' => '__ID__']));

  // ==== FLASH NOTIF ====
  @if (session('success'))
    Swal.fire({icon:'success', title:'Berhasil!', text:'{{ session('success') }}', timer:2000, showConfirmButton:false});
  @endif
  @if (session('error'))
    Swal.fire({icon:'error', title:'Gagal!', text:'{{ session('error') }}'});
  @endif
  @if ($errors->any())
    new bootstrap.Modal(document.getElementById('modalTambahlokasi')).show();
  @endif

  // ==== DATATABLES ====
  $(function () {
    $('#activeTable').DataTable({
      processing: true,
      serverSide: true,
      ajax: { url: ROUTE_INDEX, data: d => { d.option = 'active'; } },
      columnDefs: [{ width: "50px", targets: 0 }],
      columns: [
        { data: 'DT_RowIndex', name: 'DT_RowIndex', className:'text-center', orderable:false, searchable:false },
        { data: 'name',        name: 'name' },
        { data: 'action',      name: 'action', orderable:false, searchable:false },
      ]
    });

    $('#trashTable').DataTable({
      processing: true,
      serverSide: true,
      ajax: { url: ROUTE_INDEX, data: d => { d.option = 'trash'; } },
      columnDefs: [{ width: "50px", targets: 0 }],
      columns: [
        { data: 'DT_RowIndex', name: 'DT_RowIndex', className:'text-center', orderable:false, searchable:false },
        { data: 'name',        name: 'name' },
        { data: 'action',      name: 'action', orderable:false, searchable:false },
      ]
    });
  });

  // ==== TAMBAH ====
  $('#btn-tambah-lokasi').on('click', () => {
    clearFormErrors('#form-tambah-lokasi');
    $('#modalTambahlokasi').modal('show');
  });

  $('#form-tambah-lokasi').on('submit', function (e) {
    e.preventDefault();
    $.ajax({
      url: ROUTE_STORE,
      type: 'POST',
      data: $(this).serialize(),
      success: () => {
        $('#modalTambahlokasi').modal('hide');
        $('#activeTable').DataTable().ajax.reload(null, false);
        $('#trashTable').DataTable().ajax.reload(null, false);
        Swal.fire({icon:'success', title:'Berhasil!', text:'Lokasi berhasil ditambahkan', timer:2000, showConfirmButton:false});
        $('#location-name').val('');
      },
      error: (xhr) => {
        handleValidationErrors(xhr, $('#form-tambah-lokasi'));
        Swal.fire({icon:'error', title:'Gagal!', text:'Harap periksa kembali input Anda.'});
      }
    });
  });

  // ==== EDIT ====
  $(document).on('click', '.edit', function () {
    const id   = $(this).data('id');
    const name = $(this).data('name');

    clearFormErrors('#form-edit-lokasi');
    $('#edit-id').val(id);
    $('#edit-name').val(name);

    const updateUrl = ROUTE_UPDATE.replace('__ID__', encodeURIComponent(id));
    $('#form-edit-lokasi').attr('action', updateUrl);

    new bootstrap.Modal(document.getElementById('modalEditlokasi')).show();
  });

  $('#form-edit-lokasi').on('submit', function (e) {
    e.preventDefault();
    const updateUrl = $(this).attr('action'); // sudah berisi vendor + id
    $.ajax({
      url: updateUrl,
      type: 'POST',                   // _method=PUT sudah ada di form
      data: $(this).serialize(),
      success: () => {
        $('#modalEditlokasi').modal('hide');
        $('#activeTable').DataTable().ajax.reload(null, false);
        $('#trashTable').DataTable().ajax.reload(null, false);
        Swal.fire({icon:'success', title:'Berhasil!', text:'Lokasi berhasil diperbarui', timer:2000, showConfirmButton:false});
      },
      error: (xhr) => {
        handleValidationErrors(xhr, $('#form-edit-lokasi'));
        Swal.fire({icon:'error', title:'Gagal!', text:'Harap periksa kembali input Anda.'});
      }
    });
  });

  // ==== DELETE / RESTORE ====
  $(document).on('click', '.delete', function () {
    const id     = $(this).data('id');
    const option = $(this).data('option'); // delete | restore

    const title = option === 'restore' ? 'Yakin ingin memulihkan lokasi ini?' : 'Yakin ingin menghapus lokasi ini?';
    const text  = option === 'restore' ? 'Data akan dipulihkan' : 'Data akan dihapus sementara';

    Swal.fire({
      title, text, icon:'warning', showCancelButton:true,
      confirmButtonColor: option === 'restore' ? '#ffae1f' : '#d33',
      confirmButtonText: option === 'restore' ? 'Ya, pulihkan' : 'Ya, hapus!',
      cancelButtonText: 'Batal'
    }).then((res) => {
      if (!res.isConfirmed) return;

      const deleteUrl = ROUTE_DESTROY.replace('__ID__', encodeURIComponent(id));

      $.ajax({
        url: deleteUrl + '?option=' + option,
        type: 'POST',
        data: { _method: 'DELETE', _token: '{{ csrf_token() }}' },
        success: () => {
          $('#activeTable').DataTable().ajax.reload(null, false);
          $('#trashTable').DataTable().ajax.reload(null, false);
          Swal.fire(option === 'restore' ? 'Dipulihkan' : 'Terhapus!', 'Sukses.', 'success');
        },
        error: (xhr) => {
          Swal.fire({icon:'error', title:'Gagal!', text: xhr.responseJSON?.message ?? 'Terjadi kesalahan.'});
        }
      });
    });
  });

  // ==== Helpers ====
  function clearFormErrors(formSelector) {
    $(formSelector).find('.is-invalid').removeClass('is-invalid');
    $(formSelector).find('.invalid-feedback').remove();
  }

  function handleValidationErrors(xhr, form) {
    if (xhr.status === 422) {
      const errors = xhr.responseJSON?.errors || {};
      for (let field in errors) {
        let input = form.find(`[name="${field}"]`);
        if (input.length === 0 && field.includes('.')) {
          input = form.find(`[name="${field.replace(/\.\d+/, '[]')}"]`);
        }
        input.addClass('is-invalid');
        input.after(`<div class="invalid-feedback d-block">${errors[field][0]}</div>`);
      }
    } else {
      Swal.fire({icon:'error', title:'Gagal!', text:'Terjadi kesalahan pada server.'});
    }
  }
</script>
@endpush
