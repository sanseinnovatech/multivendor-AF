@extends('template.master')

@section('content')
  @if ($canCreate)
    <x-primary-button data-bs-toggle="modal" data-bs-target="#modalTambah" class="mb-4">
      Add Unit Type
    </x-primary-button>
  @endif

  <div class="card">
    <div class="card-body">
      <table class="table table-striped data-table" id="unitTypeTable">
        <thead>
          <tr>
            <th id="no">No</th>
            <th>Name Unit Type</th>
            <th width="105px">Action</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  </div>

  @include('parts.unit_type.modal.add')
  @include('parts.unit_type.modal.edit')
@endsection

@push('extraJS')
<script>
/** ===== Routes berbasis vendor aktif (aman di server) ===== */
const ROUTE_INDEX  = @json(route('unit-type.index',  ['vendor' => request()->route('vendor')]));
const ROUTE_STORE  = @json(route('unit-type.store',  ['vendor' => request()->route('vendor')]));
const ROUTE_UPDATE = @json(route('unit-type.update', ['vendor' => request()->route('vendor'), 'unit_type' => '__ID__']));
const ROUTE_DELETE = @json(route('unit-type.destroy',['vendor' => request()->route('vendor'), 'unit_type' => '__ID__']));

let dt = null;

$(function () {
  dt = $('#unitTypeTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: ROUTE_INDEX,
    columnDefs: [{ width: "50px", targets: 0 }],
    columns: [
      { data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center', orderable: false, searchable: false },
      { data: 'name',        name: 'name' },
      { data: 'action',      name: 'action', orderable: false, searchable: false },
    ]
  });
});

/* ====== Tambah ====== */
$('#formTambah').on('submit', function(e){
  e.preventDefault();
  const $f = $(this);

  $.ajax({
    url: ROUTE_STORE,
    type: 'POST',
    data: $f.serialize(),
    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
  })
  .done(res => {
    $('#modalTambah').modal('hide');
    $f.trigger('reset');
    Swal.fire({icon:'success', title:'Berhasil', text:res?.message || 'Data berhasil ditambah.', timer:1500, showConfirmButton:false});
    dt.ajax.reload(null,false);
  })
  .fail(xhr => {
    Swal.fire({icon:'error', title:'Gagal Menyimpan', text: xhr.responseJSON?.message || 'Terjadi kesalahan'});
  });
});

/* ====== Buka modal edit ====== */
$(document).on('click', '.edit', function(){
  const id   = $(this).data('id');
  const name = $(this).data('name');

  $('#edit-id').val(id);
  $('#edit-name').val(name);

  // siapkan action form PUT -> /{vendor}/unit-type/{id}
  const url = ROUTE_UPDATE.replace('__ID__', id);
  $('#formEdit').attr('action', url);

  $('#modalEdit').modal('show');
});

/* ====== Submit edit (PUT) ====== */
$('#formEdit').on('submit', function(e){
  e.preventDefault();
  const $f = $(this);

  $.ajax({
    url: $f.attr('action'), // sudah /{vendor}/unit-type/{id}
    type: 'PUT',
    data: $f.serialize(),
    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
  })
  .done(res => {
    $('#modalEdit').modal('hide');
    Swal.fire({icon:'success', title:'Berhasil', text:res?.message || 'Data berhasil diperbarui.', timer:1500, showConfirmButton:false});
    dt.ajax.reload(null,false);
  })
  .fail(xhr => {
    Swal.fire({icon:'error', title:'Gagal Menyimpan', text: xhr.responseJSON?.message || 'Terjadi kesalahan'});
  });
});

/* ====== Hapus ====== */
$(document).on('click', '.delete', function(){
  const id = $(this).data('id');

  Swal.fire({
    title: 'Apakah kamu yakin?',
    text:  'Data akan dihapus secara permanen!',
    icon:  'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor:  '#3085d6',
    confirmButtonText:  'Ya, hapus!',
    cancelButtonText:   'Batal'
  }).then(result => {
    if(!result.isConfirmed) return;

    const url = ROUTE_DELETE.replace('__ID__', id);

    $.ajax({
      url: url, type: 'DELETE',
      headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    })
    .done(res => {
      Swal.fire('Data berhasil dihapus!', res?.message || 'Berhasil', 'success');
      dt.ajax.reload(null,false);
    })
    .fail(() => Swal.fire('Gagal!', 'Data gagal dihapus.', 'error'));
  });
});
</script>
@endpush
