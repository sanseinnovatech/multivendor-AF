@extends('template.master')
{{-- modal --}}
@php  $vendor = request()->route('vendor'); @endphp

{{-- modal --}}
@section('content')
    @if ($canCreate)
        <x-primary-button data-bs-toggle="modal" data-bs-target="#modalTambah" class="mb-4">Tambah Shift</x-primary-button>
    @endif

    <div class="card">
        <div class="card-body">
            <table id="activeTable" class="table table-striped data-table">
                <thead>
                    <tr>
                        <th id="no">No</th>
                        <th>Shift</th>
                        <th width="105px">Action</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>


    @include('master-data.shift.modal.add')
    @include('master-data.shift.modal.edit')
@endsection
@push('extraJS')
<script>
$(function () {
  // DataTables
  var table = $('#activeTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: "{{ route('shift.index', ['vendor' => $vendor]) }}",  // ✅ include vendor
      data: function (d) { d.option = "active"; },
    },
    columnDefs: [{ width: "50px", targets: 0 }],
    columns: [
      { data: 'DT_RowIndex', name: 'DT_RowIndex', className:'text-center', orderable:false, searchable:false },
      { data: 'name', name: 'name', render: (data)=> 'Shift - ' + data },
      { data: 'action', name: 'action', orderable:false, searchable:false },
    ]
  });

  // CREATE
  $('#formTambah').on('submit', function (e) {
    e.preventDefault();
    const form = $(this);
    const name = ($('#name').val() || '').trim();
    if (!name) { Swal.fire({icon:'warning',title:'Validasi Gagal',text:'shift wajib diisi.'}); return; }

    $.ajax({
      url: "{{ route('shift.store', ['vendor' => $vendor]) }}", // ✅ include vendor
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
      data: form.serialize(),
      success: function (res) {
        $('#modalTambah').modal('hide'); form.trigger('reset');
        Swal.fire({icon:'success',title:'Berhasil!',text:res.message,timer:2000,showConfirmButton:false});
        table.ajax.reload();
      },
      error: function (xhr) {
        Swal.fire({icon:'error',title:'Gagal Menyimpan',text:xhr.responseJSON?.message || 'Terjadi kesalahan'});
      }
    });
  });

  // EDIT (open modal)
  $(document).on('click', '.edit', function () {
    $('#edit-id').val($(this).data('id'));
    $('#edit-name').val($(this).data('name'));
    $('#modalEdit').modal('show');
  });

  // UPDATE
  $('#formEdit').on('submit', function (e) {
    e.preventDefault();
    const form = $(this);
    const id   = $('#edit-id').val();
    const name = ($('#edit-name').val() || '').trim();
    if (!name) { Swal.fire({icon:'warning',title:'Validasi Gagal',text:'Nama shift wajib diisi.'}); return; }

    $.ajax({
      url: "/{{ $vendor }}/shift/" + encodeURIComponent(id),   // ✅ prefix vendor
      type: 'POST',
      headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
      data: form.serialize() + '&_method=PUT',
      success: function (res) {
        $('#modalEdit').modal('hide');
        Swal.fire({icon:'success',title:'Berhasil!',text:res.message,timer:2000,showConfirmButton:false});
        table.ajax.reload();
      },
      error: function (xhr) {
        Swal.fire({icon:'error',title:'Gagal Update',text:xhr.responseJSON?.message || 'Terjadi kesalahan saat update.'});
      }
    });
  });

  // DELETE (tanpa restore)
  $(document).on('click', '.delete', function () {
    var id = $(this).data('id');
    Swal.fire({
      title:'Apakah kamu yakin?', text:'Data akan dihapus secara permanen!',
      icon:'warning', showCancelButton:true, confirmButtonColor:'#d33', cancelButtonColor:'#3085d6',
      confirmButtonText:'Ya, hapus!', cancelButtonText:'Batal'
    }).then((r) => {
      if (!r.isConfirmed) return;
      $.ajax({
        url: "/{{ $vendor }}/shift/" + encodeURIComponent(id), // ✅ prefix vendor
        type: 'POST',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        data: { _method: 'DELETE' },
        success: function (res) {
          Swal.fire('Terhapus!', res.message || 'shift berhasil dihapus.', 'success');
          table.ajax.reload();
        },
        error: function (xhr) {
          Swal.fire('Gagal!', xhr.responseJSON?.message || 'Data gagal dihapus.', 'error');
        }
      });
    });
  });

});
</script>
@endpush
