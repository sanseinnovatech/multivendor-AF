@extends('template.master')
{{-- modal --}}

{{-- modal --}}
@section('content')
    @if ($canCreate)
        <x-primary-button data-bs-toggle="modal" data-bs-target="#modalTambah" class="mb-4">Tambah
            Checklist</x-primary-button>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white">
            <h6 class="mb-0 fw-bold">Filter Data</h6>
        </div>

        <div class="card-body">
            <form id="filterForm" class="row g-3 align-items-end">
                {{-- Sites --}}
                <div class="col-md-4">
                    <label for="location_id" class="form-label">Sites</label>
                    <select name="location_id" id="location_id" class="form-select">
                        <option value="all">- Pilih -</option>
                        @foreach ($location as $site)
                            <option value="{{ $site->id }}">{{ $site->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Shift --}}
                <div class="col-md-4">
                    <label for="shift_id" class="form-label">Shift</label>
                    <select name="shift_id" id="shift_id" class="form-select">
                        <option value="all">- Pilih -</option>
                        @foreach ($shift as $item)
                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Tanggal --}}
                <div class="col-md-4">
                    <label for="tanggal" class="form-label">Tanggal</label>
                    <input type="date" id="tanggal" name="tanggal" class="form-control"
                        value="{{ now()->format('Y-m-d') }}" autocomplete="off">
                </div>

                {{-- Tombol --}}
                <div class="col-12 d-flex gap-2 mt-3">
                    <button type="button" id="btnFilter" class="btn btn-primary">
                        <i class="fa fa-search me-1"></i> Cari
                    </button>

                    <button type="button" id="btnCetak" class="btn btn-info text-white">
                        <i class="fa fa-print me-1"></i> Cetak PDF
                    </button>

                    <button type="reset" id="btnReset" class="btn btn-light border">
                        <i class="fa fa-undo me-1"></i> Reset
                    </button>
                </div>
            </form>
        </div>
    </div>


    <div class="card">
        <div class="card-body">
            <table id="activeTable" class="table table-striped data-table">
                <thead>
                    <tr>
                        <th id="no">No</th>
                        <th>Code Report</th>
                        <th>Unit</th>
                        <th>Cheklist</th>
                        <th>Tanggal</th>
                        <th>Site</th>
                        <th>User</th>
                        <th>Shift</th>
                        <th>Status Checklist</th>
                        <th>Jumlah Item Rusak</th>
                        <th width="105px">Action</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>




    @include('daily.modal.add')
    @include('daily.modal.edit')
@endsection
@php($vendor = request()->route('vendor'))

@push('extraJS')
<script>
/* ====== Global AJAX CSRF (hindari 419) ====== */
$.ajaxSetup({
  headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
});

$(function () {
  /* ====== URL berbasis vendor ====== */
  const VENDOR                 = @json($vendor);
  const INDEX_URL              = @json(route('daily-report.index',       ['vendor'=> $vendor]));
  const DOWNLOAD_ALL_URL       = @json(route('daily-report.downloadAll', ['vendor'=> $vendor]));
  const SHOW_URL_TPL           = @json(route('daily-report.show',        ['vendor'=> $vendor, 'daily_report'=>'__ID__']));
  const DESTROY_URL_TPL        = @json(route('daily-report.destroy',     ['vendor'=> $vendor, 'daily_report'=>'__ID__']));
  const FORMS_BY_UNIT_TPL      = @json(route('daily-report.formsByUnit', ['vendor'=> $vendor, 'unit'=>'__UNIT__']));

  /* ====== DataTables (biarkan konfigurasi kolommu seperti semula) ====== */
  const table = $('#activeTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: INDEX_URL,
      data: function(d){
        d.option = 'active';
        const loc = $('#location_id').val(),
              sh  = $('#shift_id').val(),
              tgl = $('#tanggal').val();
        if (loc && loc !== 'all') d.location_id = loc;
        if (sh  && sh  !== 'all') d.shift_id    = sh;
        if (tgl)                  d.tanggal     = tgl;
      },
      error: (e)=> console.error('datatable error:', e?.responseText || e)
    },
    columnDefs: [{ width: "50px", targets: 0 }],
    columns: [
      { data:'DT_RowIndex', name:'DT_RowIndex', className:'text-center', orderable:false, searchable:false },
      { data:'code_report', name:'code_report' },
      { data:'vehicle',     name:'vehicle' },
      { data:'Checklist',   name:'Checklist' },
      { data:'date',        name:'date',
        render: (data) => {
          if (!data) return '-';
          const d=new Date(data), pad=n=>String(n).padStart(2,'0');
          return `${pad(d.getDate())}-${pad(d.getMonth()+1)}-${d.getFullYear()} | ${pad(d.getHours())}:${pad(d.getMinutes())}:${pad(d.getSeconds())}`;
        }
      },
      { data:'location',    name:'location' },
      { data:'user',        name:'user' },
      { data:'shift',       name:'shift', render:(v)=> 'Shift - ' + v },
      { data:'status_checklist', name:'status_checklist' },
      { data:'rusak_count', name:'rusak_count' },
      { data:'action',      name:'action', orderable:false, searchable:false },
    ]
  });

  /* ====== Filter ====== */
  $('#btnFilter').on('click', ()=> table.ajax.reload());

  /* ====== Cetak ZIP (tetap) ====== */
  $('#btnCetak').on('click', function(e){
    e.preventDefault();
    const site_id = $('#location_id').val(),
          shift_id= $('#shift_id').val(),
          tanggal = $('#tanggal').val();

    if (!site_id || site_id === 'all' || !shift_id || shift_id === 'all') {
      Swal.fire({icon:'error', title:'Oops...', text:'Silakan pilih Sites dan Shift terlebih dahulu!'});
      return;
    }

    Swal.fire({title:'Sedang menyiapkan file...', allowOutsideClick:false, didOpen:()=>Swal.showLoading()});

    $.ajax({
      url:  DOWNLOAD_ALL_URL,
      type: 'POST',
      data: { site_id, shift_id, tanggal },           // CSRF lewat header (ajaxSetup)
      xhrFields: { responseType:'blob' },
      success: function(data, status, xhr){
        Swal.close();

        const ct = xhr.getResponseHeader('Content-Type') || '';
        if (ct.includes('application/json')) {
          const fr = new FileReader();
          fr.onload = () => {
            let msg = 'Terjadi kesalahan.';
            try { const j = JSON.parse(fr.result || '{}'); if (j.error) msg = j.error; } catch {}
            Swal.fire({icon:'error', title:'Gagal!', text: msg});
          };
          fr.readAsText(data);
          return;
        }

        let filename = `Laporan_PDF_${tanggal}.zip`;
        const cd = xhr.getResponseHeader('Content-Disposition') || '';
        const m  = /filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/.exec(cd);
        if (m && m[1]) filename = m[1].replace(/['"]/g,'');

        const blob = new Blob([data], {type:'application/zip'});
        const url  = URL.createObjectURL(blob);
        const a    = document.createElement('a');
        a.href = url; a.download = filename; a.click();
        URL.revokeObjectURL(url);

        Swal.fire({icon:'success', title:'Berhasil!', text:'File ZIP berhasil didownload.'});
      },
      error: function(xhr){
        Swal.close();
        let msg = 'Folder atau file tidak ada';
        try { const j = JSON.parse(xhr.responseText); if (j.error) msg = j.error; } catch {}
        Swal.fire({icon:'error', title:'Gagal!', text: msg });
      }
    });
  });

  /* ====== Cetak/Preview per item (tetap) ====== */
  $(document).on('click', '.pdf', function(){
    const id = $(this).data('id');
    Swal.fire({
      icon:'info', title:'Cetak atau Preview?', showCancelButton:true, showDenyButton:true,
      confirmButtonText:'Cetak PDF', denyButtonText:'Preview', cancelButtonText:'Batal'
    }).then((res)=>{
      const url = SHOW_URL_TPL.replace('__ID__', id);
      if (res.isConfirmed)      window.location.href = url;
      else if (res.isDenied)    window.open(url + '?isPreview=true','_blank');
    });
  });

  /* ====== HAPUS — diperbaiki ====== */
  $(document).on('click', '.delete', function(){
    const id = $(this).data('id');

    Swal.fire({
      title:'Apakah kamu yakin?',
      text:'Data akan dihapus permanen!',
      icon:'warning',
      showCancelButton:true,
      confirmButtonColor:'#d33',
      confirmButtonText:'Ya, hapus',
      cancelButtonText:'Batal'
    }).then((r)=>{
      if (!r.isConfirmed) return;

      $.ajax({
        url:  DESTROY_URL_TPL.replace('__ID__', id),
        type: 'DELETE',                          // <-- pakai HTTP DELETE langsung
        // CSRF sudah lewat header (ajaxSetup)
        success: function(resp){
          Swal.fire('Terhapus!', resp?.message || 'Berhasil', 'success');
          table.ajax.reload(null,false);
        },
        error: function(xhr){
          let msg = 'Tidak dapat menghapus data.';
          // tampilkan pesan valid dari server
          try {
            const j = JSON.parse(xhr.responseText);
            msg = j.message || j.error || msg;
          } catch {}
          Swal.fire('Gagal!', msg, 'error');
        }
      });
    });
  });

  /* ====== (Opsional) isi checklist by unit ====== */
  const $unit = $('#unit_id'), $form = $('#form_id');
  function fillForms(forms){
    $form.empty().append(new Option('- Pilih Checklist -',''));
    (forms || []).forEach(f => $form.append(new Option(f.title, f.id)));
    if ($form.data('select2')) $form.trigger('change.select2');
  }
  function setLoading(b){ $form.prop('disabled', b); if(b){ $form.empty().append(new Option('Memuat checklist...','')); } }

  $unit?.on('change', function(){
    const unitId = $(this).val();
    if (!unitId) return fillForms([]);
    setLoading(true);
    const url = FORMS_BY_UNIT_TPL.replace('__UNIT__', encodeURIComponent(unitId));
    $.getJSON(url)
      .done(res => fillForms(res.forms || []))
      .fail(xhr => {
        fillForms([]);
        let msg = xhr.responseJSON?.message || 'Gagal memuat checklist';
        Swal.fire({icon:'error', title:'Gagal', text: msg});
      })
      .always(()=> setLoading(false));
  });
});
</script>
@endpush
