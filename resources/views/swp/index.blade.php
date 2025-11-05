@extends('template.master')
{{-- modal --}}

{{-- modal --}}
@section('content')
    @if ($canCreate)
        <x-primary-button data-bs-toggle="modal" data-bs-target="#modalTambah" class="mb-4">Tambah SWP</x-primary-button>
    @endif

    <div class="card">
        <div class="card-body">
            <table id="activeTable" class="table table-striped data-table">
                <thead>
                    <tr>
                        <th id="no">No</th>
                        <th>Judul</th>
                        <th width="105px">Action</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>


    @include('swp.modal.add')
    @include('swp.modal.edit')
@endsection
@php($vendor = request()->route('vendor'))
@push('extraJS')
<script>
$(function () {
  // DataTables
  var table = $('#activeTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      // ✅ sertakan vendor
      url: "{{ route('swp.index', ['vendor' => $vendor]) }}",
      data: function (d) { d.option = "active"; },
    },
    columnDefs: [{ width: "50px", targets: 0 }],
    columns: [
      { data: 'DT_RowIndex', name: 'DT_RowIndex', className:'text-center', orderable:false, searchable:false },
      { data: 'title',       name: 'title' },
      { data: 'action',      name: 'action', orderable:false, searchable:false },
    ]
  });

  /* ============ CREATE (FormData) ============ */
  $('#formTambah').on('submit', function (e) {
    e.preventDefault();
    const form = this;

    const title = ($('#title').val() || '').trim();
    const file  = $('#file')[0]?.files?.[0];
    if (!title || !file) {
      Swal.fire({ icon:'warning', title:'Validasi Gagal', text:'Judul dan file wajib diisi.' });
      return;
    }

    const fd = new FormData(form);
    $.ajax({
      url: "{{ route('swp.store', ['vendor' => $vendor]) }}",  // ✅
      method: 'POST',
      data: fd, processData: false, contentType: false,
      headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
      success: function (res) {
        $('#modalTambah').modal('hide');
        form.reset();
        Swal.fire({ icon:'success', title:'Berhasil!', text:res.message, timer:2000, showConfirmButton:false });
        table.ajax.reload();
      },
      error: function (xhr) {
        Swal.fire({ icon:'error', title:'Gagal Menyimpan', text: xhr.responseJSON?.message || 'Terjadi kesalahan' });
      }
    });
  });

  /* ============ EDIT (open modal) ============ */
  $(document).on('click', '.edit', function () {
    $('#edit-id').val($(this).data('id'));
    $('#edit-title').val($(this).data('title'));
    $('#modalEdit').modal('show');
  });

  /* ============ UPDATE (FormData + _method=PUT) ============ */
  $('#formEdit').on('submit', function (e) {
    e.preventDefault();
    const id    = $('#edit-id').val();
    const title = ($('#edit-title').val() || '').trim();
    if (!title) {
      Swal.fire({ icon:'warning', title:'Validasi Gagal', text:'Judul wajib diisi.' }); return;
    }

    const fd = new FormData(this);
    fd.append('_method','PUT'); // spoof PUT

    $.ajax({
      // ✅ prefix vendor
      url: "/{{ $vendor }}/swp/" + encodeURIComponent(id),
      method: 'POST',
      data: fd, processData:false, contentType:false,
      headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
      success: function (res) {
        $('#modalEdit').modal('hide');
        Swal.fire({ icon:'success', title:'Berhasil!', text:res.message, timer:2000, showConfirmButton:false });
        table.ajax.reload();
      },
      error: function (xhr) {
        Swal.fire({ icon:'error', title:'Gagal Update', text: xhr.responseJSON?.message || 'Terjadi kesalahan saat update.' });
      }
    });
  });

  /* ============ DELETE (spoof DELETE) ============ */
  $(document).on('click', '.delete', function () {
    var id = $(this).data('id');
    Swal.fire({
      title:'Apakah kamu yakin?', text:'Data akan dihapus secara permanen!', icon:'warning',
      showCancelButton:true, confirmButtonColor:'#d33', cancelButtonColor:'#3085d6',
      confirmButtonText:'Ya, hapus!', cancelButtonText:'Batal'
    }).then((r) => {
      if (!r.isConfirmed) return;
      $.ajax({
        // ✅ prefix vendor
        url: "/{{ $vendor }}/swp/" + encodeURIComponent(id),
        type: 'POST',
        data: { _method:'DELETE' },
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        success: function (res) {
          Swal.fire('Terhapus!', res.message || 'SWP berhasil dihapus.', 'success');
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
