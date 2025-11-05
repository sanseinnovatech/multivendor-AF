@extends("template.master")
@php  $vendor = request()->route('vendor'); @endphp

@section("content")
    @if ($canCreate)
        <x-primary-button class="mb-4" id="btn-tambah-manufaktur">Tambah Pabrikan</x-primary-button>
    @endif
    <div class="card">
        <div class="card-body">
            <table class="table table-striped data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th width="105px">Action</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modalTambahmanufaktur" tabindex="-1" aria-labelledby="modalTambahLokasiLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('manufactures.store') }}" id="form-tambah-manufaktur" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTambahLokasiLabel">Tambah Pabrikan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="location-name" class="form-label">Nama Pabrikan</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="location-name"
                                name="name" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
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

    <div class="modal fade" id="modalEditmanufaktur" tabindex="-1" aria-labelledby="modalEditLokasiLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="form-edit-manufaktur" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalEditLokasiLabel">Ubah Pabrikan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="edit-id">
                        <div class="mb-3">
                            <label for="edit-name" class="form-label">Nama Pabrikan</label>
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


@push("extraJS")
<script>
$(function () {
  // DataTables
  var table = $('.data-table').DataTable({
    processing: true,
    serverSide: true,
    ajax: "{{ route('manufactures.index', ['vendor' => $vendor]) }}", // ✅ include vendor
    columnDefs: [{ width: "50px", targets: 0 }],
    columns: [
      { data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center', orderable:false, searchable:false },
      { data: 'name', name: 'name' },
      { data: 'action', name: 'action', orderable:false, searchable:false },
    ]
  });

  // Show modal tambah
  $('#btn-tambah-manufaktur').on('click', function () {
    $('#modalTambahmanufaktur').modal('show');
    clearFormErrors('#form-tambah-manufaktur');
  });

  // CREATE
  $('#form-tambah-manufaktur').on("submit", function (e) {
    e.preventDefault();
    let formData = $(this).serialize();

    $.ajax({
      url: "{{ route('manufactures.store', ['vendor' => $vendor]) }}", // ✅ include vendor
      type: "POST",
      data: formData,
      headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
      success: function (res) {
        $('#modalTambahmanufaktur').modal('hide');
        table.ajax.reload();
        Swal.fire({ icon:'success', title:'Berhasil!', text:'Pabrikan berhasil ditambahkan', timer:2000, showConfirmButton:false });
        $('#location-name').val('');
      },
      error: function (xhr) {
        handleValidationErrors(xhr, $('#form-tambah-manufaktur'));
        Swal.fire({ icon:'error', title:'Gagal!', text:'Harap periksa kembali input Anda.' });
      }
    });
  });

  // EDIT (open modal)
  let routeUpdateLocation = "{{ route('manufactures.update', ['vendor' => $vendor, 'manufacture' => ':id']) }}"; // ✅ include vendor
  let routeDeleteLocation = "{{ route('manufactures.destroy', ['vendor' => $vendor, 'manufacture' => ':id']) }}"; // ✅ include vendor

  $(document).on('click', '.edit', function () {
    let id = $(this).data('id');
    let name = $(this).data('name');

    clearFormErrors('#form-edit-manufaktur');

    $('#edit-id').val(id);
    $('#edit-name').val(name);

    let updateUrl = routeUpdateLocation.replace(':id', id);
    $('#form-edit-manufaktur').attr('action', updateUrl);

    // ❌ sebelumnya: document.getElementById('#modalEditmanufaktur')
    // ✅ getElementById tanpa '#'
    const modal = new bootstrap.Modal(document.getElementById('modalEditmanufaktur'));
    modal.show();
  });

  // UPDATE
  $('#form-edit-manufaktur').on("submit", function (e) {
    e.preventDefault();
    let formData = $(this).serialize(); // sudah ada @method('PUT') di form
    let updateUrl = $(this).attr('action');

    $.ajax({
      url: updateUrl,
      type: 'POST', // spoof PUT
      data: formData,
      headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
      success: function (res) {
        $('#modalEditmanufaktur').modal('hide');
        table.ajax.reload();
        Swal.fire({ icon:'success', title:'Berhasil!', text:'Pabrikan berhasil diperbarui', timer:2000, showConfirmButton:false });
      },
      error: function (xhr) {
        handleValidationErrors(xhr, $('#form-edit-manufaktur'));
        Swal.fire({ icon:'error', title:'Gagal!', text:'Harap periksa kembali input Anda.' });
      }
    });
  });

  // DELETE
  $(document).on('click', '.delete', function () {
    let id = $(this).data('id');

    Swal.fire({
      title: 'Yakin ingin menghapus Pabrikan ini?',
      text: "Data tidak dapat dikembalikan setelah dihapus.",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#e3342f',
      cancelButtonColor: '#6c757d',
      confirmButtonText: 'Ya, hapus!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (!result.isConfirmed) return;

      const deleteUrl = routeDeleteLocation.replace(':id', id);

      $.ajax({
        url: deleteUrl,
        type: 'POST', // spoof DELETE
        data: { _method: 'DELETE', _token: '{{ csrf_token() }}' },
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        success: function () {
          table.ajax.reload();
          Swal.fire({ icon:'success', title:'Berhasil!', text:'Pabrikan berhasil dihapus', timer:2000, showConfirmButton:false });
        },
        error: function (xhr) {
          Swal.fire({ icon:'error', title:'Gagal!', text: xhr.responseJSON?.message ?? 'Data tidak bisa dihapus karena sedang digunakan.' });
        }
      });
    });
  });

  function clearFormErrors(formSelector) {
    $(formSelector).find('.is-invalid').removeClass('is-invalid');
    $(formSelector).find('.invalid-feedback').remove();
  }

  function handleValidationErrors(xhr, form) {
    if (xhr.status === 422) {
      let errors = xhr.responseJSON.errors || {};
      for (let field in errors) {
        let input = form.find(`[name="${field}"]`);
        if (input.length === 0 && field.includes('.')) {
          let nameAttr = field.replace(/\.\d+/, '[]');
          input = form.find(`[name="${nameAttr}"]`);
        }
        input.addClass('is-invalid');
        input.after(`<div class="invalid-feedback d-block">${errors[field][0]}</div>`);
      }
    } else {
      Swal.fire({ icon:'error', title:'Gagal!', text:'Terjadi kesalahan pada server.' });
    }
  }
});
</script>
@endpush
