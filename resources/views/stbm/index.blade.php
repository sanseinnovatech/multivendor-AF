@extends('template.master')
{{-- modal --}}

{{-- modal --}}
@section('content')
    <div class="mb-4">
        @if ($canCreate)
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">Tambah TBM</button>
        @endif
    </div>
    <div class="card">
        <div class="card-body">
            <table id="activeTable" class="table table-striped data-table">
                <thead>
                    <tr>
                        <th id="no">No</th>
                        <th>Nama</th>
                        <th>Lokasi</th>
                        <th>Topik</th>
                        <th>Keterangan</th>
                        <th width="105px">Action</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>


    @include('stbm.modal.add')
    @include('stbm.modal.edit')


    <template id="participant-template">
        <div class="row">
            <div class="col-lg-10">
                <input type="text" name="participant[]" class="form-control" value="" placeholder="Masukkan nama" id=""
                    required>
            </div>
            <div class="col-lg-2">
                <button type="button" class="btn btn-danger delete-participant"><i class="fa fa-trash"></i></button>
            </div>
        </div>
    </template>
    <template id="images-template">
        <div class="row">
            <div class="col-lg-10">
                <input type="file" name="images[]" class="form-control" accept="image/*" id="" required>
            </div>
            <div class="col-lg-2">
                <button type="button" class="btn btn-danger delete-image" data-id="{id}"><i
                        class="fa fa-trash"></i></button>
            </div>
        </div>
    </template>
@endsection
@php($vendor = request()->route('vendor'))
@push('extraJS')
<script>
$(function () {
  /* ============== DataTable ============== */
  var table = $('#activeTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: "{{ route('stbm.index', ['vendor' => $vendor]) }}",
      data: d => { d.option = 'active'; },
    },
    columnDefs: [{ width: "50px", targets: 0 }],
    columns: [
      { data:'DT_RowIndex', name:'DT_RowIndex', className:'text-center', orderable:false, searchable:false },
      { data:'name',        name:'name' },
      { data:'location',    name:'location' },
      { data:'topic',       name:'topic' },
      { data:'description', name:'description', orderable:false, searchable:false },
      { data:'action',      name:'action', orderable:false, searchable:false },
    ]
  });

  /* ============== CKEditor (opsional) ============== */
  window.stbmEditor = null;
  if (document.querySelector('#keterangan-add')) {
    ClassicEditor.create(document.querySelector('#keterangan-add'))
      .then(ed => window.stbmEditor = ed)
      .catch(err => console.error('CKEditor error:', err));
  }

  /* ============== CREATE (anti-dobel + set description) ============== */
  let isSubmitting = false;
  $('#formTambah').off('submit').on('submit', function (e) {
    e.preventDefault();
    if (isSubmitting) return;
    isSubmitting = true;

    const fd = new FormData(this);
    if (window.stbmEditor) {
      // GANTI nilai description (bukan append)
      fd.set('description', window.stbmEditor.getData());
    }

    const $btn = $(this).find('[type="submit"]');
    const txt  = $btn.text();
    $btn.prop('disabled', true).text('Menyimpan…');

    const idemKey = `${Date.now()}-${Math.random().toString(36).slice(2)}`;

    $.ajax({
      url: "{{ route('stbm.store', ['vendor' => $vendor]) }}",
      method: 'POST',
      data: fd, processData:false, contentType:false,
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
        'Idempotency-Key': idemKey
      }
    })
    .done(function (res) {
      $('#modalTambah').modal('hide');
      $('#formTambah')[0].reset();
      if (window.stbmEditor) window.stbmEditor.setData('');
      Swal.fire({icon:'success', title:'Berhasil!', text: res.message || 'TBM ditambahkan', timer:1600, showConfirmButton:false});
      table.ajax.reload(null, false);
    })
    .fail(function (xhr) {
      if (xhr.status === 409) {
        Swal.fire({icon:'info', title:'Sudah tersimpan', text:'Form ini sudah tersubmit. Tabel dimuat ulang.'});
        table.ajax.reload(null, false);
      } else {
        Swal.fire({icon:'error', title:'Gagal', text: xhr.responseJSON?.message || 'Terjadi kesalahan'});
      }
    })
    .always(function () {
      isSubmitting = false;
      $btn.prop('disabled', false).text(txt);
    });
  });

  /* ============== EDIT ============== */
  $(document).on('click', '.edit', function () {
    const id = $(this).data('id');
    const $f = $('#formEdit');
    $f.trigger('reset');
    $f.find('.participant').empty();
    $f.find('.images').empty();
    $f.find('.old-images').html('');
    $f.find('.deleted-images').html('');
    $('#edit-id').val(id);

    $.get("{{ route('stbm.show', ['vendor' => $vendor, 'stbm' => ':id']) }}".replace(':id', encodeURIComponent(id)))
      .done(function (data) {
        $('#edit-name').val(data?.user?.name || data?.name || '');
        $('#edit-location_id').val(data?.location_id).trigger('change');
        $('#edit-date').val(data?.date || '');
        $('#edit-topic').val(data?.topic || '');
        $('#edit-description').val(Array.isArray(data?.description) ? data.description.at(-1) ?? '' : (data?.description ?? ''));

        const parts = Array.isArray(data?.participant) ? data.participant
                    : Array.isArray(data?.participants) ? data.participants : [];
        if (parts.length) {
          parts.forEach((p, idx) => {
            $('#formEdit .participant').append(
              `<div class="row">
                 <div class="col-lg-10">
                   <input type="text" name="participant[${idx}]" class="form-control" value="${(typeof p === 'string') ? p : (p?.name||'')}" required>
                 </div>
                 <div class="col-lg-2">
                   <button type="button" class="btn btn-danger delete-participant"><i class="fa fa-trash"></i></button>
                 </div>
               </div>`
            );
          });
        } else {
          $('#formEdit .participant').append(
            `<div class="row">
               <div class="col-lg-10">
                 <input type="text" name="participant[0]" class="form-control" value="" required>
               </div>
               <div class="col-lg-2">
                 <button type="button" class="btn btn-danger delete-participant"><i class="fa fa-trash"></i></button>
               </div>
             </div>`
          );
        }

        if (Array.isArray(data?.images) && $('#formEdit .old-images').length) {
          const badges = data.images.map((img) => {
            const idImg = (typeof img === 'object') ? img.id : img;
            const url   = (typeof img === 'object') ? (img.url || img.path || '#') : img;
            const name  = (typeof img === 'object') ? (img.name || `Image ${idImg}`) : (url.split('/').pop());
            return `
              <div class="d-flex align-items-center gap-2 mb-2 old-image-badge" data-id="${idImg}">
                <a href="${url}" target="_blank" class="badge bg-secondary">${name}</a>
                <button type="button" class="btn btn-sm btn-outline-danger delete-image-table" data-id="${idImg}">
                  <i class="fa fa-trash"></i>
                </button>
                <input type="hidden" name="old_images[${idImg}]" value="${idImg}">
              </div>`;
          }).join('');
          $('#formEdit .old-images').html(badges);
        }

        $('#modalEdit').modal('show');
      })
      .fail(function (xhr) {
        Swal.fire({ icon:'error', title:'Gagal Memuat Data', text: xhr.responseJSON?.message || 'Tidak bisa mengambil detail.' });
      });
  });

  /* ============== UPDATE ============== */
  $('#formEdit').off('submit').on('submit', function (e) {
    e.preventDefault();
    const id = $('#edit-id').val();
    const fd = new FormData(this);
    fd.append('_method','PUT');

    $.ajax({
      url: "/{{ $vendor }}/stbm/" + encodeURIComponent(id),
      method: 'POST',
      data: fd, processData:false, contentType:false,
      headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
    })
    .done(function (res) {
      $('#modalEdit').modal('hide');
      Swal.fire({ icon:'success', title:'Berhasil!', text: res.message || 'TBM berhasil diubah.', timer:1600, showConfirmButton:false });
      table.ajax.reload(null, false);
    })
    .fail(function (xhr) {
      Swal.fire({ icon:'error', title:'Gagal Update', text: xhr.responseJSON?.message || 'Terjadi kesalahan saat update.' });
    });
  });

  /* ============== DELETE ============== */
  $(document).on('click', '.delete', function () {
    const id = $(this).data('id');
    Swal.fire({
      title:'Apakah kamu yakin?', text:'Data akan dihapus secara permanen!', icon:'warning',
      showCancelButton:true, confirmButtonColor:'#d33', cancelButtonColor:'#3085d6',
      confirmButtonText:'Ya, hapus!', cancelButtonText:'Batal'
    }).then((r) => {
      if (!r.isConfirmed) return;
      $.ajax({
        url: "/{{ $vendor }}/stbm/" + encodeURIComponent(id),
        type: 'POST',
        data: { _method:'DELETE' },
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
      })
      .done(function (res) {
        Swal.fire('Terhapus!', res.message || 'TBM berhasil dihapus.', 'success');
        table.ajax.reload(null, false);
      })
      .fail(function (xhr) {
        Swal.fire('Gagal!', xhr.responseJSON?.message || 'Data gagal dihapus.', 'error');
      });
    });
  });

  /* ============== Dynamic inputs ============== */
  $(document).on('click', '.add-participant', function(){
    const $wrap = $(this).closest('div').find('.participant');
    const idx   = $wrap.children('.row').length;
    $wrap.append(
      `<div class="row">
         <div class="col-lg-10">
           <input type="text" name="participant[${idx}]" class="form-control" value="" required>
         </div>
         <div class="col-lg-2">
           <button type="button" class="btn btn-danger delete-participant"><i class="fa fa-trash"></i></button>
         </div>
       </div>`
    );
  });
  $(document).on('click', '.delete-participant', function(){ $(this).closest('.row').remove(); });

  $(document).on('click', '.add-image', function(){
    const $wrap = $(this).closest('div').find('.images');
    const idx   = $wrap.children('.row').length;
    $wrap.append(
      `<div class="row">
         <div class="col-lg-10">
           <input type="file" name="images[${idx}]" class="form-control" accept="image/*" required>
         </div>
         <div class="col-lg-2">
           <button type="button" class="btn btn-danger delete-image"><i class="fa fa-trash"></i></button>
         </div>
       </div>`
    );
  });
  $(document).on('click', '.delete-image', function(){ $(this).closest('.row').remove(); });
  $(document).on('click', '.delete-image-table', function(){
    const id = $(this).data('id');
    $('#formEdit .deleted-images').append(`<input type="hidden" name="deleted_images[]" value="${id}">`);
    $(this).closest('.old-image-badge').remove();
  });
});
</script>
@endpush
