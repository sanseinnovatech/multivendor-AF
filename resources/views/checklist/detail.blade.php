@extends('template.master')

@php
  /** @var \App\Models\Form $form */
  $vendor = request()->route('vendor');
@endphp

@section('content')
  <style>
    .accordion-button:not(.collapsed){background:#fff}
    .accordion-button::after{display:none!important}
  </style>

  <div class="container">
    <h3 class="mb-3"><strong>{{ $form->title }}</strong></h3>

    @if ($canCreate)
      <x-primary-button id="addSection" class="mb-4">Tambah Section</x-primary-button>
    @endif

    <div class="accordion" id="accordionExample">
      @forelse ($form->sections as $sect)
        <div class="accordion-item shadow-sm mb-2">
          <h2 class="accordion-header border border-b">
            <div class="d-flex justify-content-between align-items-center w-100 pe-4">
              <button class="accordion-button" type="button" data-bs-toggle="collapse"
                      data-bs-target="#sect{{ $sect->id }}" aria-expanded="true"
                      aria-controls="sect{{ $sect->id }}">
                <h5 class="mb-0"><strong>{{ $sect->name }}</strong></h5>
              </button>

              <div class="ms-2 d-flex gap-2">
                @if (PermissionHelper::hasPermission('checklist-sections')->update)
                  <button class="btn btn-warning btn-sm editSection"
                          data-id="{{ $sect->id }}"
                          data-name="{{ $sect->name }}">
                    <i class="fa fa-pencil"></i>
                  </button>
                @endif

                @if (PermissionHelper::hasPermission('checklist-sections')->delete)
                  <button class="btn btn-danger btn-sm delete"
                          data-form-info="section"
                          data-id="{{ $sect->id }}">
                    <i class="fa fa-trash"></i>
                  </button>
                @endif
              </div>
            </div>
          </h2>

          <div id="sect{{ $sect->id }}" class="accordion-collapse collapse border-top">
            <div class="accordion-body">
              <table class="table table-striped align-middle">
                <thead>
                  <tr>
                    <th style="width:60px">No</th>
                    <th>Inspection Item</th>
                    <th>Status</th>
                    <th style="width:220px">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($sect->items as $idx => $item)
                    <tr>
                      <td class="border-end">{{ $idx + 1 }}</td>
                      <td class="border-end">{{ $item->name }}</td>
                      <td class="border-end">{{ $item->status->pluck('name')->join(' | ') }}</td>
                      <td>
                        @if (PermissionHelper::hasPermission('checklist-items')->update)
                          <button class="btn btn-warning btn-sm editItems"
                                  data-id="{{ $item->id }}"
                                  data-name="{{ $item->name }}"
                                  data-section_id="{{ $sect->id }}"
                                  data-status='@json($item->status->pluck("id"))'>
                            <i class="fa fa-pencil"></i>
                          </button>
                        @endif
                        @if (PermissionHelper::hasPermission('checklist-items')->delete)
                          <button class="btn btn-danger btn-sm delete"
                                  data-form-info="item"
                                  data-id="{{ $item->id }}">
                            <i class="fa fa-trash"></i>
                          </button>
                        @endif
                      </td>
                    </tr>
                  @endforeach

                  @if (PermissionHelper::hasPermission('checklist-items')->create)
                  <tr>
                    <td colspan="4">
                      <button class="btn btn-primary w-100 addItems"
                              data-section_id="{{ $sect->id }}">
                        Tambah item
                      </button>
                    </td>
                  </tr>
                  @endif
                </tbody>
              </table>
            </div>
          </div>
        </div>
      @empty
        <div class="alert alert-light border">Belum ada section.</div>
      @endforelse
    </div>
  </div>

  {{-- Modal (dipakai untuk Section & Item) --}}
  <div class="modal fade" id="modalForm" tabindex="-1" aria-labelledby="modalFormLabel" aria-hidden="true">
    <div class="modal-dialog">
      <form id="form" method="post"
            action="{{ route('checklist-sections.store', ['vendor'=>$vendor]) }}">
        @csrf
        @method('POST')
        <input type="hidden" name="form_id" value="{{ $form->id }}">
        <input type="hidden" name="form_section_id">

        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modalFormLabel">Tambah Section</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>

          <div class="modal-body">
            <div class="mb-3">
              <label for="name" class="form-label">Nama Section</label>
              <input type="text" name="name" id="name" required class="form-control"
                     placeholder="Masukkan nama section">
            </div>

            <div id="section_status"></div>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
            <button type="submit" class="btn btn-primary">Simpan</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  {{-- Template status untuk Item --}}
  <template id="status_template">
    <div class="mb-3">
      <label class="form-label">Pilih Status Jawaban</label>
      <div class="d-flex flex-wrap gap-3">
        @foreach ($status as $st)
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox"
                   id="status_{{ $st->id }}" name="status[]" value="{{ $st->id }}">
            <label class="form-check-label" for="status_{{ $st->id }}">{{ $st->name }}</label>
          </div>
        @endforeach
      </div>
    </div>
  </template>
@endsection

@push('extraJS')
<script>
/* =========================
   ROUTES DENGAN {vendor}
   ========================= */
const ROUTE_SEC_STORE  = @json(route('checklist-sections.store',  ['vendor'=>$vendor]));
const ROUTE_SEC_UPDATE = @json(route('checklist-sections.update', ['vendor'=>$vendor,'checklist_section'=>'__ID__']));
const ROUTE_SEC_DEL    = @json(route('checklist-sections.destroy',['vendor'=>$vendor,'checklist_section'=>'__ID__']));

const ROUTE_ITEM_STORE  = @json(route('checklist-items.store',  ['vendor'=>$vendor]));
const ROUTE_ITEM_UPDATE = @json(route('checklist-items.update', ['vendor'=>$vendor,'checklist_item'=>'__ID__']));
const ROUTE_ITEM_DEL    = @json(route('checklist-items.destroy',['vendor'=>$vendor,'checklist_item'=>'__ID__']));

/* ============== CSRF default ============== */
$.ajaxSetup({
  headers:{'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')}
});

/* ============== Helpers ============== */
function clearFormErrors($form){
  $form.find('.is-invalid').removeClass('is-invalid');
  $form.find('.invalid-feedback').remove();
}
function handleValidationErrors(xhr, $form){
  clearFormErrors($form);
  if (xhr.status===422 && xhr.responseJSON?.errors){
    const errs = xhr.responseJSON.errors;
    for (const f in errs){
      const $i = $form.find(`[name="${f}"]`);
      $i.addClass('is-invalid').after(`<div class="invalid-feedback d-block">${errs[f][0]}</div>`);
    }
  } else {
    Swal.fire({icon:'error', title:'Gagal', text: xhr.responseJSON?.message || 'Terjadi kesalahan.'});
  }
}

/* ============== SECTION ============== */
$('#addSection').on('click', function(){
  const $m = $('#modalForm');
  $m.find('.modal-title').text('Tambah Section');
  $m.find('form').attr('action', ROUTE_SEC_STORE);
  $m.find('[name="_method"]').val('POST');
  $m.find('[name="name"]').val('').attr('placeholder','Masukkan nama section');
  $m.find('label[for="name"]').text('Nama Section');
  $m.find('#section_status').html(''); // tidak butuh status untuk Section
  $m.modal('show');
});

$('.editSection').on('click', function(){
  const id = $(this).data('id'), name = $(this).data('name');
  const $m = $('#modalForm');
  $m.find('.modal-title').text('Ubah Section');
  $m.find('form').attr('action', ROUTE_SEC_UPDATE.replace('__ID__', encodeURIComponent(id)));
  $m.find('[name="_method"]').val('PUT');
  $m.find('[name="name"]').val(name).attr('placeholder','Masukkan nama section');
  $m.find('label[for="name"]').text('Nama Section');
  $m.find('#section_status').html('');
  $m.modal('show');
});

/* ============== ITEM ============== */
$('.addItems').on('click', function(){
  const section_id = $(this).data('section_id');
  const $m = $('#modalForm');
  $m.find('.modal-title').text('Tambah Item');
  $m.find('form').attr('action', ROUTE_ITEM_STORE);
  $m.find('[name="_method"]').val('POST');
  $m.find('[name="name"]').val('').attr('placeholder','Masukkan nama item');
  $m.find('label[for="name"]').text('Nama Item');
  $m.find('[name="form_section_id"]').val(section_id);
  $m.find('#section_status').html($('#status_template').html());
  $m.modal('show');
});

$('.editItems').on('click', function(){
  const id = $(this).data('id');
  const name = $(this).data('name');
  const section_id = $(this).data('section_id');
  const statusIds = $(this).data('status') || [];

  const $m = $('#modalForm');
  $m.find('.modal-title').text('Ubah Item');
  $m.find('form').attr('action', ROUTE_ITEM_UPDATE.replace('__ID__', encodeURIComponent(id)));
  $m.find('[name="_method"]').val('PUT');
  $m.find('[name="name"]').val(name).attr('placeholder','Masukkan nama item');
  $m.find('label[for="name"]').text('Nama Item');
  $m.find('[name="form_section_id"]').val(section_id);

  let tmpl = $('#status_template').html();
  (statusIds || []).forEach(s => { tmpl = tmpl.replace(`id="status_${s}"`,
                                                       `id="status_${s}" checked`); });
  $m.find('#section_status').html(tmpl);
  $m.modal('show');
});

/* ============== SUBMIT (Section/Item) ============== */
$('#form').on('submit', function(e){
  e.preventDefault();
  const $f = $(this);
  const url = $f.attr('action');
  const method = $f.find('[name="_method"]').val() || $f.attr('method');

  $.ajax({ url, type: method, data: $f.serialize() })
    .done(res=>{
      $('#modalForm').modal('hide');
      Swal.fire({icon:'success', title:'Berhasil!', text:res.message, timer:1500, showConfirmButton:false})
        .then(()=>location.reload());
    })
    .fail(xhr=>handleValidationErrors(xhr,$f));
});

/* ============== DELETE (Section/Item) ============== */
$(document).on('click', '.delete', function(){
  const id = $(this).data('id');
  const kind = $(this).data('form-info'); // 'section' | 'item'
  const url = (kind === 'section'
              ? ROUTE_SEC_DEL.replace('__ID__', encodeURIComponent(id))
              : ROUTE_ITEM_DEL.replace('__ID__', encodeURIComponent(id)));

  Swal.fire({
    title:'Apakah kamu yakin?', text:'Data akan dihapus permanen!',
    icon:'warning', showCancelButton:true,
    confirmButtonText:'Ya, hapus!', cancelButtonText:'Batal'
  }).then(res=>{
    if (!res.isConfirmed) return;
    $.ajax({ url, type:'DELETE' })
      .done(r=>{
        Swal.fire({icon:'success', title:'Terhapus!', text:r.message}).then(()=>location.reload());
      })
      .fail(xhr=>{
        Swal.fire({icon:'error', title:'Gagal!', text: xhr.responseJSON?.message || 'Data gagal dihapus.'});
      });
  });
});
</script>
@endpush
