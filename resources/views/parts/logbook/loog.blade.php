@extends('template.master')

@section('content')
    @include('parts.logbook.modal.add')
    @include('parts.logbook.modal.edit')

    <a href="{{ route('logbooks.index') }}" class="btn btn-info me-auto">Back</a>
    @if ($canCreate)
        <button type="button" class="btn btn-primary me-auto add-log-book" id="add-log-book">logbook add</button>
    @endif
    <div class="mb-3 text-center w-100">
        <h3 class="m-0">{{ $unit_code }}</h3>
    </div>
    <div class="card">
        <div class="card-body">
            <table class="table table-striped data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th width="105px">Action</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('extraJS')
    <script>
        $(function() {
            var table = $('.data-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('logbooks.show', ['logbook' => $unit_id]) }}",
                columnDefs: [{
                    width: "50px",
                    targets: 0
                }],
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        className: 'text-center',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'date',
                        name: 'date',
                        render: function(data, type, row) {
                            if (!data) return '';
                            const date = new Date(data);
                            const day = String(date.getDate()).padStart(2, '0');
                            const month = String(date.getMonth() + 1).padStart(2, '0');
                            const year = date.getFullYear();
                            return `${day}-${month}-${year}`;
                        }
                    },
                    {
                        data: 'description',
                        name: 'description'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ]
            });

            $(document).on("click", ".add-log-book", function() {
                $(".invalid-feedback").text("");
                $('#lookbookForm')[0].reset();
                var unit_id = {{ $unit_id }};

                $("#unit_id").val(unit_id);

                const modal = new bootstrap.Modal(document.getElementById('lookbookModal'));
                modal.show();
            });

            $(document).on("click", ".edit", function() {
                $(".invalid-feedback").text("")
                var id = $(this).data('id');
                var date = $(this).data('date');
                var description = $(this).data('description');

                // Ubah ini ke URL update sesuai route Anda
                var updateUrl = `/logbooks/${id}`;
                $("#lookbookModalEdit form").attr("action", updateUrl);
                $("#date_edit").val(date);
                $("#description_edit").val(description);
                $("#lookbookModalEdit").modal("show");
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
                            url: '/logbooks/' + id,
                            type: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                    'content')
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
