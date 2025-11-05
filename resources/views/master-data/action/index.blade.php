@extends('template.master')

@section('content')
  <x-primary-button data-bs-toggle="modal" data-bs-target="#modalTambahAction">Tambah Action</x-primary-button>

  <table id="actionTable" class="table table-striped data-table">
    <thead>
      <tr>
        <th id="no">No</th>
        <th>Kelompok</th>
        <th>Nama Action</th>
        <th>Base URL</th>
        <th width="105px">Action</th>
      </tr>
    </thead>
    <tbody></tbody>
  </table>

  @include('master-data.action.modal.add')
  @include('master-data.action.modal.edit')
@endsection

@push('extraJS')
<script>
// =========================
// Route berbasis vendor
// =========================
const ROUTE_ACTIONS_INDEX = @json(route('actions.index', ['vendor'=>request()->route('vendor')]));
const ROUTE_ACTIONS_STORE = @json(route('actions.store', ['vendor'=>request()->route('vendor')]));
const BASE_ACTIONS_URL    = ROUTE_ACTIONS_INDEX.replace(/\/$/, ''); // "/{vendor}/actions"

// =========================
// DataTables
// =========================
let dt = null;

$(function () {
  dt = $('#actionTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: ROUTE_ACTIONS_INDEX,
      error: (xhr) => console.error('DT error:', xhr.status, xhr.responseText),
    },
    columnDefs: [{ width:"50px", targets:0 }],
    columns: [
      // 1) No.
      { data:'DT_RowIndex', name:'DT_RowIndex', className:'text-center', orderable:false, searchable:false },
      // 2) Kelompok (parent_menu)  <-- WAJIB ada supaya jumlah kolom cocok dengan thead!
      { data:'parent_menu', name:'parent_menu' },
      // 3) Nama Action
      { data:'name',        name:'name' },
      // 4) Base URL
      { data:'base_url',    name:'base_url' },
      // 5) Action buttons
      { data:'action',      name:'action', orderable:false, searchable:false },
    ]
  });
});

// helper CSRF
const CSRF = () => $('meta[name="csrf-token"]').attr('content');

// =========================
// Create
// =========================
$('#formTambahAction').on('submit', function (e) {
  e.preventDefault();
  const $f = $(this);

  $.ajax({
    url: ROUTE_ACTIONS_STORE,
    type: 'POST',
    data: $f.serialize(),
    headers: { 'X-CSRF-TOKEN': CSRF() }
  })
  .done(res => {
    $('#modalTambahAction').modal('hide');
    $f.trigger('reset');
    Swal.fire({icon:'success', title:'Berhasil!', text:res?.message || 'Action berhasil ditambahkan', timer:1600, showConfirmButton:false});
    dt.ajax.reload(null,false);
  })
  .fail(xhr => {
    Swal.fire({icon:'error', title:'Gagal Menyimpan', text: xhr.responseJSON?.message || 'Terjadi kesalahan'});
  });
});

// =========================
// Buka Modal Edit
// =========================
$(document).on('click', '.edit', function () {
  const id           = $(this).data('id');
  const name         = $(this).data('name');
  const base_url     = $(this).data('base_url');
  const parent_name  = $(this).data('parent_name'); // ini diisi dari controller: $row->parent_menu

  // set action form -> /{vendor}/actions/{id}
  $('#formEditAction').attr('action', `${BASE_ACTIONS_URL}/${id}`);

  // isi field
  $('#edit-id').val(id);
  $('#edit-name').val(name);
  $('#edit-base_url').val(base_url);
  // pastikan id input-nya konsisten dengan name="parent_menu"
  $('#edit-parent_menu').val(parent_name);

  $('#modalEditAction').modal('show');
});

// =========================
// Submit Edit (pakai POST + _method=PUT)
// =========================
$('#formEditAction').on('submit', function (e) {
  e.preventDefault();
  const $f = $(this);

  const payload = $f.serialize() + '&_method=PUT';

  $.ajax({
    url: $f.attr('action'),   // /{vendor}/actions/{id}
    type: 'POST',             // spoof PUT
    data: payload,
    headers: { 'X-CSRF-TOKEN': CSRF() }
  })
  .done(res => {
    $('#modalEditAction').modal('hide');
    Swal.fire({icon:'success', title:'Berhasil!', text:res?.message || 'Action berhasil diupdate', timer:1600, showConfirmButton:false});
    dt.ajax.reload(null,false);
  })
  .fail(xhr => {
    Swal.fire({icon:'error', title:'Gagal Update', text: xhr.responseJSON?.message || 'Terjadi kesalahan saat update.'});
  });
});

// =========================
// Hapus (pakai POST + _method=DELETE)
// =========================
$(document).on('click', '.delete', function () {
  const id = $(this).data('id');

  Swal.fire({
    title:'Hapus action?', text:'Data akan dihapus permanen.',
    icon:'warning', showCancelButton:true,
    confirmButtonColor:'#d33', confirmButtonText:'Hapus', cancelButtonText:'Batal'
  }).then(res => {
    if (!res.isConfirmed) return;

    $.ajax({
      url: `${BASE_ACTIONS_URL}/${encodeURIComponent(id)}`,
      type: 'POST',
      data: { _method:'DELETE', _token: CSRF() },
      headers: { 'X-CSRF-TOKEN': CSRF() }
    })
    .done(resp => {
      Swal.fire('Terhapus!', resp?.message || 'Action dihapus', 'success');
      dt.ajax.reload(null,false);
    })
    .fail(xhr => {
      Swal.fire('Gagal!', xhr.responseJSON?.message || 'Data gagal dihapus.', 'error');
    });
  });
});
</script>
@endpush



