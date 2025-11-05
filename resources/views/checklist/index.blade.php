@extends('template.master')
{{-- modal --}}
@php $vendor = request()->route('vendor'); @endphp

{{-- modal --}}
@section('content')
    @if ($canCreate)
        <x-primary-button data-bs-toggle="modal" data-bs-target="#modalTambah" class="mb-4">Tambah Data
            Checklist</x-primary-button>
    @endif

    <div class="card">
        <div class="card-body">
            <table id="activeTable" class="table table-striped data-table">
                <thead>
                    <tr>
                        <th id="no">No</th>
                        <th>Judul inspeksi</th>
                        <th>Tipe</th>
                        <th>Catatan</th>
                        <th width="105px">Action</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>

    @include('checklist.modal.add')
    @include('checklist.modal.edit')
@endsection
@push('extraJS')
<script type="text/javascript">
/* =========================
   ROUTES BERBASIS {vendor}
   ========================= */
const ROUTE_INDEX  = @json(route('checklist.index',  ['vendor' => request()->route('vendor')]));
const ROUTE_STORE  = @json(route('checklist.store',  ['vendor' => request()->route('vendor')]));
const ROUTE_SHOW   = @json(route('checklist.show',   ['vendor' => request()->route('vendor'), 'checklist' => '__ID__']));
const ROUTE_UPDATE = @json(route('checklist.update', ['vendor' => request()->route('vendor'), 'checklist' => '__ID__']));
const ROUTE_DELETE = @json(route('checklist.destroy',['vendor' => request()->route('vendor'), 'checklist' => '__ID__']));

let dt = null;

/* ==============
   CSRF DEFAULT
   ============== */
$.ajaxSetup({
  headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
});

/* =========================
   INIT DATATABLES + SELECT2
   ========================= */
$(function () {
  // DataTable
  dt = $('#activeTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: ROUTE_INDEX,
      data: function (d) { d.option = 'active'; }
    },
    columnDefs: [
      { width: "50px", targets: 0 },
      { width: "250px", targets: 1 }
    ],
    columns: [
      { data: 'DT_RowIndex', name: 'DT_RowIndex', className:'text-center', orderable:false, searchable:false },
      { data: 'title',       name: 'title' },
      { data: 'type_unit',   name: 'type_unit' },
      { data: 'note',        name: 'note' },
      { data: 'action',      name: 'action', orderable:false, searchable:false }
    ]
  });

  // Select2 di modal Tambah
  $('#modalTambah').on('shown.bs.modal', function(){
    $("#modalTambah .type-unit").select2({
      dropdownParent: $('#modalTambah'),
      width: '100%',
      allowClear: true,
      theme: "bootstrap",
      placeholder: "Pilih tipe inspeksi"
    }).trigger('change'); // pastikan render
  }).on('hidden.bs.modal', function(){
    $("#modalTambah .type-unit").val(null).trigger('change');
    clearFormErrors('#formTambah');
    $('#formTambah')[0]?.reset();
  });

  // Select2 di modal Edit
  $('#modalEdit').on('shown.bs.modal', function(){
    $("#modalEdit .type-unit").select2({
      dropdownParent: $('#modalEdit'),
      width: '100%',
      allowClear: true,
      theme: "bootstrap",
      placeholder: "Pilih tipe inspeksi"
    });
  }).on('hidden.bs.modal', function(){
    clearFormErrors('#formEdit');
    $('#formEdit')[0]?.reset();
    $("#modalEdit .type-unit").val(null).trigger('change');
  });
});

/* ==========
   UTILITIES
   ========== */
function refreshTable() {
  if (dt) dt.ajax.reload(null, false); // false = tetap di halaman yg sama
}

function clearFormErrors(formSelector) {
  const $form = $(formSelector);
  $form.find('.is-invalid').removeClass('is-invalid');
  $form.find('.invalid-feedback').remove();
}

function handleValidationErrors(xhr, $form) {
  clearFormErrors($form);
  if (xhr.status === 422 && xhr.responseJSON?.errors) {
    const errors = xhr.responseJSON.errors;
    for (let field in errors) {
      let $input = $form.find(`[name="${field}"]`);
      if (!$input.length && field.includes('.')) {
        // support array fields
        const nameAttr = field.replace(/\.\d+/, '[]');
        $input = $form.find(`[name="${nameAttr}"]`);
      }
      $input.addClass('is-invalid');
      $input.after(`<div class="invalid-feedback d-block">${errors[field][0]}</div>`);
    }
  }
}

/* ========
   CREATE
   ======== */
$(document).on('submit', '#formTambah', function (e) {
  e.preventDefault();
  const $form = $(this);

  $.post(ROUTE_STORE, $form.serialize())
    .done(function (res) {
      $('#modalTambah').modal('hide');
      $form.trigger('reset');
      $("#modalTambah .type-unit").val(null).trigger('change');

      Swal.fire({ icon:'success', title:'Berhasil!', text:res.message || 'Data checklist berhasil ditambahkan.', timer:2000, showConfirmButton:false });
      refreshTable();
    })
    .fail(function (xhr) {
      Swal.fire({ icon:'error', title:'Gagal Menyimpan', text: xhr.responseJSON?.message || 'Terjadi kesalahan' });
      handleValidationErrors(xhr, $form);
    });
});

/* =====================
   OPEN EDIT MODAL (FILL)
   ===================== */
$(document).on('click', '.edit', function () {
  const id        = $(this).data('id');
  const title     = $(this).data('title') ?? '';
  const note      = $(this).data('note') ?? '';
  const typeUnit  = $(this).data('type_unit') ?? '';

  $('#edit-id').val(id);
  $('#edit-title').val(title);
  $('#edit-note').val(note);
  $('#edit-type_unit').val(typeUnit).trigger('change');

  // Set action URL (pakai template route)
  const actionUrl = ROUTE_UPDATE.replace('__ID__', encodeURIComponent(id));
  $('#formEdit').attr('action', actionUrl);

  $('#modalEdit').modal('show');
});

/* =====
   EDIT
   ===== */
$(document).on('submit', '#formEdit', function (e) {
  e.preventDefault();
  const $form = $(this);
  const url   = $form.attr('action');

  // Pakai spoofing _method=PUT agar aman di semua server
  const data = $form.serialize() + '&_method=PUT';

  $.post(url, data)
    .done(function (res) {
      $('#modalEdit').modal('hide');
      Swal.fire({ icon:'success', title:'Berhasil!', text:res.message || 'Data checklist berhasil diupdate.', timer:2000, showConfirmButton:false });
      refreshTable();
    })
    .fail(function (xhr) {
      Swal.fire({ icon:'error', title:'Gagal Update', text:xhr.responseJSON?.message || 'Terjadi kesalahan saat update.' });
      handleValidationErrors(xhr, $form);
    });
});

/* =======
   DELETE
   ======= */
$(document).on('click', '.delete', function () {
  const id = $(this).data('id');
  Swal.fire({
    title: 'Apakah kamu yakin?',
    text: 'Data akan dihapus secara permanen!',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#3085d6',
    confirmButtonText: 'Ya, hapus!',
    cancelButtonText: 'Batal'
  }).then((result) => {
    if (!result.isConfirmed) return;

    const url = ROUTE_DELETE.replace('__ID__', encodeURIComponent(id));
    $.post(url, { _method: 'DELETE' })
      .done(function (res) {
        Swal.fire('Terhapus!', res.message || 'Data checklist berhasil dihapus.', 'success');
        refreshTable();
      })
      .fail(function (xhr) {
        Swal.fire('Gagal!', xhr.responseJSON?.message || 'Gagal menghapus data, Data sedang digunakan.', 'error');
      });
  });
});

/* ==========================
   (Opsional) LINK KE DETAIL
   ========================== */
// Jika butuh generate link "detail" manual dari JS:
function checklistDetailUrl(id) {
  return ROUTE_SHOW.replace('__ID__', encodeURIComponent(id));
}
</script>
@endpush

