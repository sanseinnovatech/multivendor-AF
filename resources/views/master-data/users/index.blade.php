@extends('template.master')

@section('content')
  @if ($canCreate)
    <button class="mb-4 btn btn-primary add">Tambah Users</button>
  @endif

  <nav>
    <div class="nav nav-tabs" id="nav-tab" role="tablist">
      <button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home" type="button"
              role="tab" aria-controls="nav-home" aria-selected="true">User Aktif</button>
      <button class="nav-link" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile" type="button"
              role="tab" aria-controls="nav-profile" aria-selected="false">User Hapus</button>
    </div>
  </nav>

  <div class="tab-content" id="nav-tabContent">
    <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
      <div class="card">
        <div class="card-body">
          <table id="activeTable" class="table table-striped data-table w-100">
            <thead>
            <tr>
              <th id="no">No</th>
              <th>Nama</th>
              <th>Tgl Lahir</th>
              <th>NIK</th>
              <th>NO HP</th>
              <th>Email</th>
              <th>Username</th>
              <th>Sites</th>
              <th>Role</th>
              <th width="105px">Action</th>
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
          <table id="trashTable" class="table table-striped data-table w-100">
            <thead>
            <tr>
              <th id="no">No</th>
              <th>Nama</th>
              <th>Tgl Lahir</th>
              <th>NIK</th>
              <th>NO HP</th>
              <th>Email</th>
              <th>Username</th>
              <th>Sites</th>
              <th>Role</th>
              <th width="105px">Action</th>
            </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  {{-- kirim variabel ke partial --}}
  @include('master-data.users.modal', ['rolesList' => $roles, 'locationList' => $location])
@endsection

@push('extraJS')
<script>
const VENDOR            = @json(request()->route('vendor'));
const ROUTE_USERS_INDEX = @json(route('users.index', ['vendor'=>request()->route('vendor')]));
const ROUTE_USERS_STORE = @json(route('users.store', ['vendor'=>request()->route('vendor')]));
const RAW_USERS_INDEX   = @json(route('users.index', ['vendor'=>request()->route('vendor')]));
const BASE_USERS_URL    = (RAW_USERS_INDEX || '').replace(/\/$/, ''); // contoh: "/misal/users"

let dtActive = null, dtTrash = null;

function fmtDate(d){
  if(!d) return '-';
  const t=new Date(d);
  return `${String(t.getDate()).padStart(2,'0')}-${String(t.getMonth()+1).padStart(2,'0')}-${t.getFullYear()}`;
}

function initTables(){
  if (!$.fn.DataTable.isDataTable('#activeTable')) {
    dtActive = $('#activeTable').DataTable({
      processing:true, serverSide:true,
      ajax:{ url: ROUTE_USERS_INDEX, data: d => { d.option = 'active'; } },
      language:{ emptyTable:'Belum ada data' },
      columnDefs:[{ width:'50px', targets:0 }],
      columns:[
        {data:'DT_RowIndex', name:'DT_RowIndex', className:'text-center', orderable:false, searchable:false},
        {data:'name',       name:'name'},
        {data:'tgl_lahir',  name:'tgl_lahir', render:fmtDate},
        {data:'nik',        name:'nik',       render:d=>d||'-'},
        {data:'no_hp',      name:'no_hp',     render:d=>d||'-'},
        {data:'email',      name:'email'},
        {data:'username',   name:'username'},
        {data:'sites',      name:'sites'},
        {data:'role',       name:'role'},
        {data:'action',     name:'action', orderable:false, searchable:false},
      ]
    });
  }
  if (!$.fn.DataTable.isDataTable('#trashTable')) {
    dtTrash = $('#trashTable').DataTable({
      processing:true, serverSide:true,
      ajax:{ url: ROUTE_USERS_INDEX, data: d => { d.option = 'trash'; } },
      language:{ emptyTable:'Tidak ada data di tong sampah' },
      columnDefs:[{ width:'50px', targets:0 }],
      columns:[
        {data:'DT_RowIndex', name:'DT_RowIndex', className:'text-center', orderable:false, searchable:false},
        {data:'name',       name:'name'},
        {data:'tgl_lahir',  name:'tgl_lahir', render:fmtDate},
        {data:'nik',        name:'nik',       render:d=>d||'-'},
        {data:'no_hp',      name:'no_hp',     render:d=>d||'-'},
        {data:'email',      name:'email'},
        {data:'username',   name:'username'},
        {data:'sites',      name:'sites'},
        {data:'role',       name:'role'},
        {data:'action',     name:'action', orderable:false, searchable:false},
      ]
    });
  }
}
function reloadTables(){ if (dtActive) dtActive.ajax.reload(null,false); if (dtTrash) dtTrash.ajax.reload(null,false); }
function clearErrors($f){ $f.find('.is-invalid').removeClass('is-invalid'); $f.find('.invalid-feedback').remove(); }
function applyErrors(xhr,$f){
  if(xhr.status===422 && xhr.responseJSON?.errors){
    for(const k in xhr.responseJSON.errors){
      let $i=$f.find(`[name="${k}"]`);
      if(!$i.length&&k.includes('.')) $i=$f.find(`[name="${k.replace(/\.\d+/,'[]')}"]`);
      $i.addClass('is-invalid').after(`<div class="invalid-feedback d-block">${xhr.responseJSON.errors[k][0]}</div>`);
    }
  }
}

$(function(){
  initTables();

  // ===== ADD
  $('.add').on('click', function(){
    clearErrors($('#addForm'));
    $('#addForm')[0].reset();
    $('#addModal .select2').val(null).trigger('change');
    $('#addModal').modal('show');
  });
  $('#addForm').on('submit', function(e){
    e.preventDefault();
    const $f=$(this); clearErrors($f);
    $.post(ROUTE_USERS_STORE, $f.serialize())
      .done(()=>{ $('#addModal').modal('hide'); Swal.fire({icon:'success',title:'Berhasil',timer:1500,showConfirmButton:false}); reloadTables(); })
      .fail(xhr=>{ Swal.fire('Gagal','User gagal ditambah','error'); applyErrors(xhr,$f); });
  });

  // ===== EDIT
  $(document).on('click','.edit', function(){
    const $f=$('#editForm'); clearErrors($f);
    const id=$(this).data('id');
    $f.attr('action', `${BASE_USERS_URL}/${id}`); // PUT ke {vendor}/users/{id}
    $('#name_edit').val($(this).data('name'));
    $('#tgl_lahir_edit').val($(this).data('tgl_lahir'));
    $('#nik_edit').val($(this).data('nik'));
    $('#no_hp_edit').val($(this).data('no_hp'));
    $('#email_edit').val($(this).data('email'));
    $('#username_edit').val($(this).data('username'));
    $('#roles_edit').val(String($(this).data('roles')||'')).trigger('change');
    $('#location_edit').val(String($(this).data('location')||'')).trigger('change');
    $('#editModal').modal('show');
  });
  $('#editForm').on('submit', function(e){
    e.preventDefault();
    const $f=$(this); clearErrors($f);
    $.ajax({ url:$f.attr('action'), method:'POST', data:$f.serialize() }) // @method('PUT') di form
      .done(()=>{ $('#editModal').modal('hide'); Swal.fire({icon:'success',title:'Berhasil',timer:1500,showConfirmButton:false}); reloadTables(); })
      .fail(xhr=>{ applyErrors(xhr,$f); });
  });

  // ===== DELETE / RESTORE (FIX: handler hilang → tambah lagi)
  $(document).on('click','.delete', function(){
    const id     = $(this).data('id');
    const option = $(this).data('option') || 'delete'; // 'delete' | 'restore' | 'force-delete'
    const title  = option==='restore' ? 'Pulihkan user?' : (option==='force-delete' ? 'Hapus permanen?' : 'Hapus user?');

    Swal.fire({ title, icon:'warning', showCancelButton:true, confirmButtonText:'Ya' })
      .then(res=>{
        if(!res.isConfirmed) return;

        $.ajax({
          url: `${BASE_USERS_URL}/${id}?option=${encodeURIComponent(option)}`,
          type: 'POST',
          headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
          data: { _method:'DELETE' }
        })
        .done(resp=>{ Swal.fire('Sukses', (resp && resp.message) ? resp.message : 'Berhasil diproses', 'success'); reloadTables(); })
        .fail(xhr=>{
          let msg = 'Tidak dapat memproses data.';
          try { const j = JSON.parse(xhr.responseText); if (j.message) msg = j.message; } catch(e){}
          Swal.fire('Gagal', msg, 'error');
        });
      });
  });

  // select2 dalam modal
  $('#addModal .select2').select2({ dropdownParent: $('#addModal'), width:'100%' });
  $('#editModal .select2').select2({ dropdownParent: $('#editModal'), width:'100%' });
});
</script>
@endpush
