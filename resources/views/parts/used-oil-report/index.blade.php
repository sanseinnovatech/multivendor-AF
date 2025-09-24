@extends('template.master')

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="" class="mb-4 row">
                <div class="mb-3 col-md-3">
                    <label for="unit_id" class="form-label">Unit</label>
                    <select class="form-select unit" id="unit_id" name="unit_id">
                        <option value="all"> Pilih Unit </option>
                        @foreach ($units as $unit)
                            <option value="{{ $unit->id }}">{{ $unit->unit_code }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3 col-md-3">
                    <label for="location_id" class="form-label">Lokasi</label>
                    @if ($is_admin)
                        <select class="form-select location" id="location_id" name="location_id">
                            <option value="all"> Semua Lokasi </option>
                            @foreach ($locations as $location)
                                <option value="{{ $location->id }}">{{ $location->name }}</option>
                            @endforeach
                        </select>
                    @else
                        <input type="text" readonly class="form-control" value="{{ auth()->user()->location->name }}">
                    @endif
                </div>
                <div class="mb-3 col-md-3">
                    <label for="start_date" class="form-label">Tanggal Awal</label>
                    <input type="date" class="form-control" id="date_awal" name="date_awal"
                        placeholder="Pilih tanggal awal">
                </div>
                <div class="mb-3 col-md-3">
                    <label for="end_date" class="form-label">Tanggal Akhir</label>
                    <input type="date" class="form-control" id="date_akhir" name="date_akhir"
                        placeholder="Pilih tanggal akhir">
                </div>
            </form>

            <table class="table table-striped data-table w-100">
                <thead class="text-center align-middle">
                    <tr>
                        <th rowspan="2">No</th>
                        <th rowspan="2">Unit</th>
                        <th rowspan="2">Deskripsi</th>
                        <th rowspan="2">Lokasi</th>
                        <th colspan="4">Pemakaian Oli</th>
                        <th rowspan="2">Tanggal</th>
                    </tr>
                    <tr>
                        <th>Mesin</th>
                        <th>Transmisi</th>
                        <th>Hidrolik</th>
                        <th>Gardan</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
@endsection

@push('extraJS')
    <script>
        $(function() {
            $("#date_akhir").on("change", function() {
                let dateAwal = $("#date_awal").val();
                let dateAkhir = $(this).val();

                $("#error-message-date_akhir").text("");

                if (dateAwal && dateAkhir) {
                    if (new Date(dateAkhir) < new Date(dateAwal)) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Tanggal tidak valid',
                            text: 'Tanggal Akhir tidak boleh kurang dari Tanggal Awal!',
                        });

                        $(this).val("");
                        $("#error-message-date_akhir").text(
                            "Tanggal Akhir tidak boleh kurang dari Tanggal Awal."
                        );
                    } else {
                        $('.data-table').DataTable().ajax.reload();
                    }
                }
            });



            // Inisialisasi Select2
            $('#unit_id').select2({
                width: '100%',
                theme: 'bootstrap',
                placeholder: 'Pilih Unit',
                // allowClear: true,
            });
            $('#location_id').select2({
                width: '100%',
                theme: 'bootstrap',
                placeholder: 'Pilih Lokasi',
                // allowClear: true,

            });

            // Inisialisasi DataTables
            var table = $('.data-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('used-oil-report.index') }}",
                    data: function(d) {
                        if ($('#unit_id').val() !== 'all') {
                            d.unit_id = $('#unit_id').val();
                        }
                        if ($('#location_id').val() !== 'all') {
                            d.location_id = $('#location_id').val();
                        }
                        let startDate = $('#date_awal').val();
                        let endDate = $('#date_akhir').val();

                        // Kirim sebagai array jika dua-duanya ada
                        if (startDate && endDate) {
                            d.date = [startDate, endDate];
                        } else if (startDate) {
                            d.date = [startDate];
                        } else {
                            d.date = [];
                        }
                        console.log(d);
                    },
                    error: function(e) {
                        console.log(e);
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        className: 'text-center align-middle',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'unit',
                        name: 'unit',
                        className: 'align-middle'
                    },
                    {
                        data: 'description',
                        name: 'description',
                        className: 'align-middle'
                    },
                    {
                        data: 'location',
                        name: 'location',
                        className: 'align-middle'
                    },
                    {
                        data: 'engine',
                        name: 'engine',
                        className: 'text-center',
                        render: function(data) {
                            return (data ?? 0) + ' l';
                        }
                    },
                    {
                        data: 'transmission',
                        name: 'transmission',
                        className: 'text-center',
                        render: function(data) {
                            return (data ?? 0) + ' l';
                        }
                    },
                    {
                        data: 'hidraulic',
                        name: 'hidraulic',
                        className: 'text-center',
                        render: function(data) {
                            return (data ?? 0) + ' l';
                        }
                    },
                    {
                        data: 'gardan',
                        name: 'gardan',
                        className: 'text-center',
                        render: function(data) {
                            return (data ?? 0) + ' l';
                        }
                    },

                    {
                        data: 'date',
                        name: 'date',
                        className: 'align-middle'
                    }
                ]
            });

            // Trigger reload saat filter berubah
            $('#unit_id, #location_id, #date_awal, #date_akhir').on('change', function() {
                table.ajax.reload();
            });

        });
    </script>
@endpush
