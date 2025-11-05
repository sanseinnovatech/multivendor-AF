@extends('template.master')

@php
  // Ambil vendor aktif dari route segment
  $vendor = request()->route('vendor');

  // Semua URL dibangun via route() supaya SELALU bawa {vendor}
  $MONTHLY_INDEX_URL = route('monthly-report.index', ['vendor' => $vendor]);

  // Template URL untuk PDF: placeholder diganti di JS
  // Param urutan: {vendor}/monthly/{untId}/{month}/{year}/{shift}/pdf
  $MONTHLY_PDF_TPL = route('monthly.pdf', [
    'vendor' => $vendor,
    'untId'  => '__U__',
    'month'  => '__M__',
    'year'   => '__Y__',
    'shift'  => '__S__',
  ]);
@endphp

@section('content')
  <div class="card">
    <div class="card-body">
      <table id="activeTable" class="table table-striped data-table w-100">
        <thead>
          <tr>
            <th id="no">No</th>
            <th>Vehicle</th>
            <th>Code Unit</th>
            <th>Jumlah Checklist</th>
            <th>Hours meter</th>
            <th width="105px">Action</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  </div>

  {{-- Modal Pilih Parameter Monthly --}}
  <div class="modal fade" id="modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <form id="form">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title fw-bold">Monthly Inspection</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>

          <div class="modal-body">
            {{-- Tahun --}}
            <div class="mb-3">
              <label for="year" class="form-label fw-semibold">Tahun</label>
              <select class="form-select select2-year" name="year" id="year">
                @php
                  $currentYear = now()->year;
                  $startYear   = $currentYear - 10;
                @endphp
                @for ($y = $startYear; $y <= $currentYear; $y++)
                  <option value="{{ $y }}" {{ $y == $currentYear ? 'selected' : '' }}>
                    {{ $y }}
                  </option>
                @endfor
              </select>
            </div>

            {{-- Bulan --}}
            <div class="mb-3">
              <label for="month" class="form-label fw-semibold">Bulan</label>
              <select name="month" class="form-select" id="month">
                <option value="">- Pilih -</option>
                @php
                  $months = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
                @endphp
                @foreach ($months as $num => $name)
                  <option value="{{ $num }}">{{ $name }}</option>
                @endforeach
              </select>
            </div>

            <input type="hidden" name="unitId" id="unitId">

            {{-- Shift --}}
            <div class="mb-3">
              <label for="shift" class="form-label fw-semibold">Shift</label>
              <select name="shift_id" class="form-select shift" id="shift">
                <option value="">- Pilih -</option>
                @foreach ($shift as $item)
                  <option value="{{ $item->id }}">Shift - {{ $item->name }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
            <button type="submit" class="btn btn-primary">Cetak PDF</button>
          </div>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('extraJS')
<script>
$(document).ready(function () {
  // ====== Konstanta URL yang SELALU bawa {vendor} (dibangun dari Blade) ======
  const MONTHLY_INDEX_URL = {!! json_encode($MONTHLY_INDEX_URL, JSON_UNESCAPED_SLASHES) !!};
  const MONTHLY_PDF_TPL   = {!! json_encode($MONTHLY_PDF_TPL,   JSON_UNESCAPED_SLASHES) !!};

  // ====== Guard DataTables: cegah re-init (error tn/3) ======
  const $table  = $('#activeTable');
  const options = {
    processing: true,
    serverSide: true,
    ajax: { url: MONTHLY_INDEX_URL },
    columnDefs: [{ width: "50px", targets: 0 }],
    columns: [
      {data:'DT_RowIndex',       name:'DT_RowIndex', className:'text-center', orderable:false, searchable:false},
      {data:'vehicle',           name:'vehicle'},
      {data:'unit_code',         name:'unit_code'},
      {data:'jumlah_checklist',  name:'jumlah_checklist'},
      {data:'hours_meter',       name:'hours_meter'},
      {data:'action',            name:'action', orderable:false}
    ]
  };

  let dt;
  if ($.fn.DataTable.isDataTable($table)) {
    dt = $table.DataTable();
    dt.ajax.url(MONTHLY_INDEX_URL).load(null, false);
  } else {
    dt = $table.DataTable(options);
  }

  // ====== Klik tombol print di baris tabel → buka modal ======
  $(document).on('click', '.print', function () {
    $('#unitId').val($(this).data('id'));
    $('#modal').modal('show');
  });

  // ====== Submit modal → open PDF (SELALU include vendor karena base dari route()) ======
  $('#form').on('submit', function (e) {
    e.preventDefault();
    const shift  = $('#shift').val();
    const unitId = $('#unitId').val();
    const year   = $('#year').val();
    const month  = $('#month').val();

    if (!shift || !unitId || !year || !month) {
      Swal.fire({ icon:'error', title:'Oops...', text:'Semua field harus diisi' });
      return;
    }

    // Ganti placeholder di template URL
    const url = MONTHLY_PDF_TPL
      .replace('__U__', encodeURIComponent(unitId))
      .replace('__M__', encodeURIComponent(month))
      .replace('__Y__', encodeURIComponent(year))
      .replace('__S__', encodeURIComponent(shift));

    window.open(url, '_blank'); // buka di tab baru (URL sudah mengandung {vendor})
    $('#modal').modal('hide');
  });

  // ====== Select2 di dalam modal (hindari double init) ======
  function ensureSelect2($el, parent) {
    if ($el.hasClass('select2-hidden-accessible')) return;
    $el.select2({ dropdownParent: parent, width:'100%', theme:'bootstrap', allowClear:true, placeholder:'Pilih' });
  }
  ensureSelect2($('#modal .shift'), $('#modal'));
  ensureSelect2($('#modal #year'),  $('#modal'));
  ensureSelect2($('#modal #month'), $('#modal'));
});
</script>
@endpush
