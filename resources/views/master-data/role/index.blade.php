@extends('template.master')

@section('content')
@php
    $actionsFormat = [];
    foreach ($actions as $val) {
        $actionsFormat[$val->parent_menu][] = (object)['id'=>$val->id,'name'=>$val->name];
    }
@endphp

<x-primary-button data-bs-toggle="modal" data-bs-target="#modalTambahRole" class="mb-4">
  Tambah Role
</x-primary-button>

<nav>
  <div class="nav nav-tabs" id="nav-tab" role="tablist">
    <button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home" type="button" role="tab">Role Aktif</button>
    <button class="nav-link" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile" type="button" role="tab">Role Hapus</button>
  </div>
</nav>

<div class="tab-content" id="nav-tabContent">
  <div class="tab-pane fade show active" id="nav-home" role="tabpanel">
    <div class="card"><div class="card-body">
      <table id="activeTable" class="table table-striped data-table">
        <thead>
          <tr>
            <th id="no">No</th>
            <th>Role</th>
            <th>All Location</th>
            <th>Is Operator</th>
            <th width="105px">Action</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div></div>
  </div>

  <div class="tab-pane fade" id="nav-profile" role="tabpanel">
    <div class="card"><div class="card-body">
      <table id="trashTable" class="table table-striped data-table">
        <thead>
          <tr>
            <th id="no">No</th>
            <th>Role</th>
            <th>All Location</th>
            <th>Is Operator</th>
            <th width="105px">Action</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div></div>
  </div>
</div>

@include('master-data.role.modal.add')
@include('master-data.role.modal.edit')
@endsection
@push('extraJS')
<script>
// =========================
// Konstanta Route & Vendor
// =========================
const VENDOR                 = @json(request()->route('vendor')); // contoh: "misal"
const ROUTE_ROLES_INDEX      = @json(route('roles.index',  ['vendor'=>request()->route('vendor')]));
const ROUTE_ROLES_STORE      = @json(route('roles.store',  ['vendor'=>request()->route('vendor')]));
const ROUTE_ROLE_AKSES_TPL   = @json(route('roles.akses',  ['vendor'=>request()->route('vendor'), 'id'=>'__ID__']));
const ROUTE_ROLE_UPDATE_TPL  = @json(route('roles.update', ['vendor'=>request()->route('vendor'), 'role'=>'__ID__']));
// BASE url untuk DELETE/RESTORE
const BASE_ROLES_URL         = ROUTE_ROLES_INDEX.replace(/\/$/, ''); // "/{vendor}/roles"

// CSRF helper
function csrf() { return $('meta[name="csrf-token"]').attr('content'); }

// =========================
// DataTables
// =========================
let dtActive = null, dtTrash = null;

function initTables(){
  if (!$.fn.DataTable.isDataTable('#activeTable')) {
    dtActive = $('#activeTable').DataTable({
      processing: true,
      serverSide: true,
      ajax: {
        url: ROUTE_ROLES_INDEX,
        data: d => { d.option = 'active'; },
        error: xhr => console.error('Active DT error:', xhr.status, xhr.responseText),
      },
      columnDefs: [{ width: "50px", targets: 0 }],
      columns: [
        { data:'DT_RowIndex', name:'DT_RowIndex', className:'text-center', orderable:false, searchable:false },
        { data:'role',        name:'role' },
        { data:'all_site',    name:'all_site' },
        { data:'is_Operator', name:'is_Operator' },
        { data:'action',      name:'action', orderable:false, searchable:false },
      ]
    });
  }

  if (!$.fn.DataTable.isDataTable('#trashTable')) {
    dtTrash = $('#trashTable').DataTable({
      processing: true,
      serverSide: true,
      ajax: {
        url: ROUTE_ROLES_INDEX,
        data: d => { d.option = 'trash'; },
        error: xhr => console.error('Trash DT error:', xhr.status, xhr.responseText),
      },
      columnDefs: [{ width: "50px", targets: 0 }],
      columns: [
        { data:'DT_RowIndex', name:'DT_RowIndex', className:'text-center', orderable:false, searchable:false },
        { data:'role',        name:'role' },
        { data:'all_site',    name:'all_site' },
        { data:'is_Operator', name:'is_Operator' },
        { data:'action',      name:'action', orderable:false, searchable:false },
      ]
    });
  }
}
function reloadTables(){
  if (dtActive) dtActive.ajax.reload(null, false);
  if (dtTrash)  dtTrash.ajax.reload(null, false);
}

// =========================
// Tambah Role
// =========================
$('#formTambahRole').on('submit', function(e){
  e.preventDefault();
  const $f = $(this);
  $.ajax({
    url: ROUTE_ROLES_STORE,
    method: 'POST',
    data: $f.serialize(),
    headers: { 'X-CSRF-TOKEN': csrf() }
  })
  .done(res => {
    $('#modalTambahRole').modal('hide');
    $f.trigger('reset');

    // bersihkan “select all” & checkbox di modal tambah (opsional)
    $('#modalTambahRole [name="read-all"], [name="update-all"], [name="create-all"], [name="delete-all"]').prop('checked', false).trigger('change');
    $('#modalTambahRole [name="reads[]"], [name="updates[]"], [name="creates[]"], [name="deletes[]"]').prop('checked', false).trigger('change');

    Swal.fire({ icon:'success', title:'Berhasil!', text:res?.message || 'Role berhasil ditambahkan', timer:1800, showConfirmButton:false });
    reloadTables();
  })
  .fail(xhr => {
    Swal.fire({ icon:'error', title:'Gagal Menyimpan', text: xhr.responseJSON?.message || 'Terjadi kesalahan' });
  });
});

// =========================
// Buka Modal Edit
// =========================
$(document).on('click', '.edit', function(){
  const id          = $(this).data('id');
  const role        = $(this).data('role');
  const all_site    = $(this).data('all-site');     // 0/1
  const is_operator = $(this).data('is-operator');  // 0/1

  // set action form edit (/vendor/roles/{id})
  const $form = $('#formEditRole');
  $form.attr('action', ROUTE_ROLE_UPDATE_TPL.replace('__ID__', id));

  // isi field dasar
  $('#edit-id').val(id);
  $('#edit-role').val(role);
  $('#edit-all-site').prop('checked', !!Number(all_site));
  $('#edit-is-operator').prop('checked', !!Number(is_operator));

  // reset semua checkbox akses
  $('#modalEditRole [name="reads[]"], [name="creates[]"], [name="updates[]"], [name="deletes[]"]').prop('checked', false).trigger('change');
  $('#modalEditRole [name="read-all"], [name="create-all"], [name="update-all"], [name="delete-all"]').prop('checked', false).trigger('change');
  $('#modalEditRole [name="read-all-menu"], [name="create-all-menu"], [name="update-all-menu"], [name="delete-all-menu"]').prop('checked', false).trigger('change');

  // load akses role (untuk centang checkbox)
  const urlAkses = ROUTE_ROLE_AKSES_TPL.replace('__ID__', id);
  $.get(urlAkses)
    .done(data => {
      (data?.access || []).forEach(d => {
        // d.action_id, d.read, d.create, d.update, d.delete → 0/1
        $(`#modalEditRole [name="reads[]"][value="${d.action_id}"]`).prop('checked', !!Number(d.read)).trigger('change');
        $(`#modalEditRole [name="creates[]"][value="${d.action_id}"]`).prop('checked', !!Number(d.create)).trigger('change');
        $(`#modalEditRole [name="updates[]"][value="${d.action_id}"]`).prop('checked', !!Number(d.update)).trigger('change');
        $(`#modalEditRole [name="deletes[]"][value="${d.action_id}"]`).prop('checked', !!Number(d.delete)).trigger('change');
      });
    })
    .always(() => $('#modalEditRole').modal('show'));
});

// =========================
// Submit Edit (PUT spoof)
// =========================
$('#formEditRole').on('submit', function(e){
  e.preventDefault();
  const $f = $(this);
  $.ajax({
    url: $f.attr('action'),        // sudah /{vendor}/roles/{id}
    method: 'POST',                // pakai @method('PUT') di Blade
    data: $f.serialize(),
    headers: { 'X-CSRF-TOKEN': csrf() }
  })
  .done(res => {
    $('#modalEditRole').modal('hide');
    Swal.fire({ icon:'success', title:'Berhasil!', text:res?.message || 'Role berhasil diupdate', timer:1800, showConfirmButton:false });
    reloadTables();
  })
  .fail(xhr => {
    Swal.fire({ icon:'error', title:'Gagal Update', text: xhr.responseJSON?.message || 'Terjadi kesalahan saat update.' });
  });
});

// =========================
// Delete / Restore / Force Delete
// tombol .delete memiliki data-option: delete | restore | force-delete
// =========================
$(document).on('click', '.delete', function(){
  const id     = $(this).data('id');
  const option = $(this).data('option') || 'delete';

  Swal.fire({
    title: option === 'restore' ? 'Pulihkan role?' : (option === 'force-delete' ? 'Hapus permanen?' : 'Hapus role?'),
    text:  option === 'restore' ? 'Data akan dipulihkan.' : (option === 'force-delete' ? 'Data akan dihapus permanen!' : 'Data akan dipindahkan ke trash.'),
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: option === 'restore' ? '#ffae1f' : (option === 'force-delete' ? '#a10000' : '#d33'),
    confirmButtonText: option === 'restore' ? 'Pulihkan' : 'Hapus',
    cancelButtonText: 'Batal'
  }).then(res => {
    if (!res.isConfirmed) return;

    $.ajax({
      url: `${BASE_ROLES_URL}/${id}?option=${encodeURIComponent(option)}`,
      type: 'POST',
      data: { _method:'DELETE', _token: csrf() }
    })
    .done(resp => {
      Swal.fire('Sukses', resp?.message || 'Berhasil diproses', 'success');
      reloadTables();
    })
    .fail(xhr => {
      Swal.fire('Gagal', xhr.responseJSON?.message || 'Tidak dapat memproses data.', 'error');
    });
  });
});

// =========================
// (Opsional) Helper "Select All" Akses
// - Checkbox global: name="read-all" / "create-all" / dst
// - Checkbox per-menu: name="read-all-menu" data-menu="abc"
// - Checkbox item: name="reads[]" data-menu="abc"
// Pastikan struktur input di modal mengikuti pola ini.
// =========================
function toggleAllByName(name, checked) {
  $(`#modalEditRole [name="${name}[]"]`).prop('checked', checked).trigger('change');
  $(`#modalTambahRole [name="${name}[]"]`).prop('checked', checked).trigger('change');
}
$(document).on('change', '#modalEditRole [name="read-all"]',   function(){ toggleAllByName('reads',   this.checked); });
$(document).on('change', '#modalEditRole [name="create-all"]', function(){ toggleAllByName('creates', this.checked); });
$(document).on('change', '#modalEditRole [name="update-all"]', function(){ toggleAllByName('updates', this.checked); });
$(document).on('change', '#modalEditRole [name="delete-all"]', function(){ toggleAllByName('deletes', this.checked); });

$(document).on('change', '#modalTambahRole [name="read-all"]',   function(){ toggleAllByName('reads',   this.checked); });
$(document).on('change', '#modalTambahRole [name="create-all"]', function(){ toggleAllByName('creates', this.checked); });
$(document).on('change', '#modalTambahRole [name="update-all"]', function(){ toggleAllByName('updates', this.checked); });
$(document).on('change', '#modalTambahRole [name="delete-all"]', function(){ toggleAllByName('deletes', this.checked); });

// Per-menu
function toggleMenu(group, name, checked) {
  $(`#modalEditRole [name="${name}[]"][data-menu="${group}"]`).prop('checked', checked).trigger('change');
  $(`#modalTambahRole [name="${name}[]"][data-menu="${group}"]`).prop('checked', checked).trigger('change');
}
$(document).on('change', '#modalEditRole [name="read-all-menu"]',   function(){ toggleMenu($(this).data('menu'), 'reads',   this.checked); });
$(document).on('change', '#modalEditRole [name="create-all-menu"]', function(){ toggleMenu($(this).data('menu'), 'creates', this.checked); });
$(document).on('change', '#modalEditRole [name="update-all-menu"]', function(){ toggleMenu($(this).data('menu'), 'updates', this.checked); });
$(document).on('change', '#modalEditRole [name="delete-all-menu"]', function(){ toggleMenu($(this).data('menu'), 'deletes', this.checked); });

$(document).on('change', '#modalTambahRole [name="read-all-menu"]',   function(){ toggleMenu($(this).data('menu'), 'reads',   this.checked); });
$(document).on('change', '#modalTambahRole [name="create-all-menu"]', function(){ toggleMenu($(this).data('menu'), 'creates', this.checked); });
$(document).on('change', '#modalTambahRole [name="update-all-menu"]', function(){ toggleMenu($(this).data('menu'), 'updates', this.checked); });
$(document).on('change', '#modalTambahRole [name="delete-all-menu"]', function(){ toggleMenu($(this).data('menu'), 'deletes', this.checked); });

// =========================
// Init
// =========================
$(function(){
  initTables();

  // Switch tab → biar nge-load sesuai tab saat user pindah
  $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
    const target = $(e.target).attr('data-bs-target');
    if (target === '#nav-home'   && dtActive) dtActive.ajax.reload(null, false);
    if (target === '#nav-profile' && dtTrash) dtTrash.ajax.reload(null, false);
  });
});
</script>
@endpush
