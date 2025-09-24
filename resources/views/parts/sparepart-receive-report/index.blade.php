@extends('template.master')

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="" class="mb-4 row">
                <div class="mb-3 col-md-4">
                    <label for="location_id" class="form-label">Lokasi</label>
                    @if ($is_admin)
                        <select class="form-select location" id="location_id" name="location_id">
                            <option value="all">Semua Lokasi</option>
                            @foreach ($location as $l)
                                <option value="{{ $l->id }}">{{ $l->name }}</option>
                            @endforeach
                        </select>
                    @else
                        <input type="text" readonly class="form-control" value="{{ auth()->user()->location->name }}">
                    @endif
                </div>
                <div class="mb-3 col-md-4">
                    <label for="rak_id" class="form-label">Rak</label>
                    <select class="form-select location" id="rak_id" name="rak_id">
                        <option value="all">Pilih Rak</option>
                        @foreach ($rak as $r)
                            <option value="{{ $r->id }}">{{ $r->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3 col-md-4">
                    <label for="supplier_id" class="form-label">Suplier</label>
                    <select class="form-select location" id="supplier_id" name="supplier_id">
                        <option value="all">Pilih Suplier</option>
                        @foreach ($supplier as $s)
                            <option value="{{ $s->id }}">{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3 col-md-6">
                    <label for="date_awal" class="form-label">Tanggal Awal</label>
                    <input type="date" class="form-control" id="date_awal" name="date_awal">
                </div>
                <div class="mb-3 col-md-6">
                    <label for="date_akhir" class="form-label">Tanggal Akhir</label>
                    <input type="date" class="form-control" id="date_akhir" name="date_akhir">
                    <p class="text-danger" id="error-message-date_akhir"></p>
                </div>
            </form>

            <table class="table table-striped data-table w-100">
                <thead class="text-center align-middle">
                    <tr>
                        <th>No</th>
                        <th>Part No</th>
                        <th>Part No. 2</th>
                        <th>Deskripsi</th>
                        <th>Suplier</th>
                        <th>Harga</th>
                        <th>Lokasi</th>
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
            $('#location_id').select2({
                width: '100%',
                theme: 'bootstrap',
                placeholder: 'Pilih Lokasi',
                // allowClear: true,

            });

            $('#rak_id').select2({
                width: '100%',
                theme: 'bootstrap',
                placeholder: 'Pilih Rak',
                // allowClear: true,

            });

            $('#supplier_id').select2({
                width: '100%',
                theme: 'bootstrap',
                placeholder: 'Pilih Suplier',
                // allowClear: true,

            });

            // Inisialisasi DataTables
            var table = $('.data-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('sparepart-receive-report.index') }}",
                    data: function(d) {
                        if ($('#location_id').val() !== 'all') {
                            d.location_id = $('#location_id').val();
                        }
                        if ($('#rak_id').val() !== 'all') {
                            d.rak_id = $('#rak_id').val();
                        }
                        if ($('#supplier_id').val() !== 'all') {
                            d.supplier_id = $('#supplier_id').val();
                        }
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
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        className: 'text-center align-middle',
                        orderable: false,
                        searchable: false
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
                        data: 'supplier',
                        name: 'supplier',
                    },
                    {
                        data: 'price',
                        name: 'price',
                        render: function(data) {
                            if (data == null) return 'IDR 0';
                            return 'IDR ' + data.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                        }
                    },
                    {
                        data: 'location',
                        name: 'location',
                    },
                    {
                        data: 'qty',
                        name: 'qty',
                    },
                    {
                        data: 'date',
                        name: 'date',
                        render: function(data) {
                            if (!data) return '';
                            let date = new Date(data);
                            let day = ("0" + date.getDate()).slice(-2);
                            let month = ("0" + (date.getMonth() + 1)).slice(-2);
                            let year = date.getFullYear();
                            return `${day}-${month}-${year}`;
                        }
                    },
                    {
                        data: 'user',
                        name: 'user',
                    },
                ]
            });

            // Trigger reload saat filter berubah
            $('#location_id,#rak_id,#supplier_id, #date_awal, #date_akhir').on('change', function() {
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
                            url: '/sparepart-receive-report/' + id,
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
