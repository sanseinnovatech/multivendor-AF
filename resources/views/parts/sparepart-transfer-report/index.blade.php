@extends("template.master")

@section("content")
    <div class="card">
        <div class="card-body">
            <form action="" class="row mb-4">
                <div class="mb-3 col-md-4">
                    <label for="date_awal" class="form-label">Tanggal Awal</label>
                    <input type="date" class="form-control" id="date_awal" name="date_awal">
                </div>
                <div class="mb-3 col-md-4">
                    <label for="date_akhir" class="form-label">Tanggal Akhir</label>
                    <input type="date" class="form-control" id="date_akhir" name="date_akhir">
                    <p class="text-danger" id="error-message-date_akhir"></p>
                </div>
            </form>

            <table class="table table-striped data-table w-100">
                <thead class="text-center align-middle">
                    <tr>
                        <th rowspan="2">No</th>
                        <th rowspan="2">Part No</th>
                        <th rowspan="2">Part No. 2</th>
                        <th rowspan="2">Deskripsi</th>
                        <th colspan="2">Sites</th>
                        <th rowspan="2">Quantity</th>
                        <th rowspan="2">Tanggal</th>
                        <th rowspan="2">User</th>
                    </tr>
                    <tr>
                        <th>Dari</th>
                        <th>Ke</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
@endsection

@push("extraJS")
    <script>
        $(function () {
            $("#date_akhir").on("change", function () {
                let dateAwal = $("#date_awal").val();
                let dateAkhir = $(this).val();

                $("#error-message-date_akhir").text("");

                if (dateAwal && dateAkhir) {
                    if (new Date(dateAkhir) < new Date(dateAwal)) {
                        // SweetAlert
                        Swal.fire({
                            icon: 'error',
                            title: 'Tanggal tidak valid',
                            text: 'Tanggal Akhir tidak boleh kurang dari Tanggal Awal!',
                        });

                        $(this).val("");

                        $("#error-message-date_akhir").text(
                            "Tanggal Akhir tidak boleh kurang dari Tanggal Awal.");
                    }
                }
            });

            // Inisialisasi DataTables
            var table = $('.data-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('sparepart-transfer-report.index') }}",
                    data: function (d) {
                        let startDate = $('#date_awal').val();
                        let endDate = $('#date_akhir').val();

                        if (startDate && endDate) {
                            d.date = [startDate, endDate];
                        } else if (startDate) {
                            d.date = [startDate];
                        } else {
                            d.date = [];
                        }
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center align-middle', orderable: false, searchable: false },
                    { data: 'part_number_1', name: 'part_number_1' },
                    { data: 'part_number_2', name: 'part_number_2' },
                    { data: 'description', name: 'description' },
                    { data: 'location_from', name: 'location_from' },
                    { data: 'location_to', name: 'location_to' },
                    { data: 'qty', name: 'qty' },
                    { data: 'date', name: 'date' },
                    { data: 'user', name: 'user' },
                ]

            });

            $('#date_awal, #date_akhir').on('change', function () {
                table.ajax.reload();
            });

        });
    </script>
@endpush
