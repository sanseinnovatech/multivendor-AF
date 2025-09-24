@extends('template.master')

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="" class="row mb-4">
                <div class="mb-3 col-md-4">
                    <label for="unit_id" class="form-label">Unit</label>
                    <select class="form-select unit" id="unit_id" name="unit_id">
                        <option value="all"> Pilih Unit </option>
                        @foreach ($units as $unit)
                            <option value="{{ $unit->id }}">{{ $unit->unit_code }}</option>
                        @endforeach
                    </select>
                </div>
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
                        <th>No</th>
                        <th>Unit</th>
                        <th>Part No</th>
                        <th>Part No. 2</th>
                        <th>Deskripsi</th>
                        <th>Quantity</th>
                        <th>Tanggal</th>
                        <th>User</th>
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

            // Inisialisasi Select2
            $('#unit_id').select2({
                width: '100%',
                theme: 'bootstrap',
                placeholder: 'Pilih Unit',
            });

            // Inisialisasi DataTables
            var table = $('.data-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('sparepart-sell-report.index') }}",
                    data: function(d) {
                        if ($('#unit_id').val() !== 'all') {
                            d.unit_id = $('#unit_id').val();
                        }
                        d.date_awal = $('#date_awal').val();
                        d.date_akhir = $('#date_akhir').val();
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
                    },
                    {
                        data: 'part_number_1',
                        name: 'part_number_1',
                    },
                    {
                        data: 'part_number_2',
                        name: 'part_number_1',
                    },
                    {
                        data: 'description',
                        name: 'description',
                    },
                    {
                        data: 'qty',
                        name: 'qty',
                    },
                    {
                        data: 'date',
                        name: 'date',
                    },
                    {
                        data: 'user',
                        name: 'user',
                    },
                ]
            });

            // Trigger reload saat filter berubah
            $('#unit_id, #date_awal, #date_akhir').on('change', function() {
                table.ajax.reload();
            });



            $(document).on("click", ".delete", function() {
                var id = $(this).data("id");

                Swal.fire({
                    title: 'Apakah kamu yakin?',
                    text: "Data akan dihapus secara permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '/sparepart-sell-report/' + id,
                            type: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(res) {
                                Swal.fire('Terhapus!', res.message, 'success');
                                $('.data-table').DataTable().ajax.reload();
                            },
                            error: function(xhr) {
                                console.log(xhr);
                                Swal.fire('Gagal!', 'Data gagal dihapus.', 'error');
                            }
                        });
                    }
                });
            });
        });
    </script>
@endpush
