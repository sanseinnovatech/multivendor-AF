<div class="modal fade" id="modal" tabindex="-1" aria-labelledby="modalTambahShiftLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="form">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold">Monthly Inspection</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>

        <div class="modal-body">
          <div class="mb-3">
            <label for="year" class="form-label fw-semibold">Tahun</label>
            <select class="form-select select2-year" name="year" id="year">
              @php
                $currentYear = now()->year;
                $startYear   = $currentYear - 10;
                $endYear     = $currentYear;
              @endphp
              @for ($y = $startYear; $y <= $endYear; $y++)
                <option value="{{ $y }}" {{ $y == $currentYear ? 'selected' : '' }}>
                  {{ $y }}
                </option>
              @endfor
            </select>
          </div>

          <div class="mb-3">
            <label for="month" class="form-label fw-semibold">Bulan</label>
            <select name="month" class="form-select" id="month">
              <option value="">- Pilih -</option>
              @php
                $months = [
                  1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',
                  7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember',
                ];
              @endphp
              @foreach ($months as $num => $name)
                <option value="{{ $num }}" {{ old('month', request('month')) == $num ? 'selected' : '' }}>
                  {{ $name }}
                </option>
              @endforeach
            </select>
          </div>

          <input type="hidden" name="unitId" id="unitId">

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

@php
  // Ambil vendor aktif dari route
  $vendor = request()->route('vendor');

  // Template URL untuk PDF yang SUDAH menyertakan {vendor}
  $MONTHLY_PDF_TPL = route('monthly.pdf', [
    'vendor' => $vendor,
    'untId'  => '__U__',
    'month'  => '__M__',
    'year'   => '__Y__',
    'shift'  => '__S__',
  ]);

  // URL datatable index yang juga menyertakan vendor
  $MONTHLY_INDEX_URL = route('monthly-report.index', ['vendor' => $vendor]);
@endphp

@push('extraJS')
<script>
$(document).ready(function () {
  // Select2 untuk shift DI dalam modal id="modal" (bukan modalTambah)
  $('#modal .shift').select2({
    dropdownParent: $('#modal'),
    width: '100%',
    allowClear: true,
    theme: 'bootstrap',
    placeholder: 'Pilih Shift'
  });

  // Template URL (sudah termasuk vendor), tinggal replace placeholder
  const MONTHLY_PDF_TPL  = {!! json_encode($MONTHLY_PDF_TPL, JSON_UNESCAPED_SLASHES) !!};
  const MONTHLY_INDEX_URL= {!! json_encode($MONTHLY_INDEX_URL, JSON_UNESCAPED_SLASHES) !!};

  // (Kalau kamu pakai DataTables di halaman ini)
  if (typeof $.fn.DataTable === 'function' && $('#activeTable').length) {
    $('#activeTable').DataTable({
      processing: true,
      serverSide: true,
      ajax: { url: MONTHLY_INDEX_URL },
      columnDefs: [{ width: "50px", targets: 0 }],
      columns: [
        {data:'DT_RowIndex', name:'DT_RowIndex', className:'text-center', orderable:false, searchable:false},
        {data:'vehicle',           name:'vehicle'},
        {data:'unit_code',         name:'unit_code'},
        {data:'jumlah_checklist',  name:'jumlah_checklist'},
        {data:'hours_meter',       name:'hours_meter'},
        {data:'action',            name:'action', orderable:false }
      ]
    });
  }

  // Submit modal → bangun URL dari route template (bawa vendor)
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

    const url = MONTHLY_PDF_TPL
      .replace('__U__', encodeURIComponent(unitId))
      .replace('__M__', encodeURIComponent(month))
      .replace('__Y__', encodeURIComponent(year))
      .replace('__S__', encodeURIComponent(shift));

    window.open(url, '_blank');     // <-- selalu /{vendor}/monthly/...
    $('#modal').modal('hide');
  });

  // Saat klik tombol .print di tabel → isi hidden unitId & buka modal
  $(document).on('click', '.print', function () {
    $('#unitId').val($(this).data('id'));
    $('#modal').modal('show');
  });
});
</script>
@endpush
