@extends('template.master')

@section('content')
    @if ($canCreate)
        <button class="mb-4 btn btn-primary add">Tambah Suplier</button>
    @endif
    <div class="card">
        <div class="card-body">
            <table class="table table-striped data-table">
                <thead>
                    <tr>
                        <th id="no">No</th>
                        <th>Nama</th>
                        <th>Person responsible</th>
                        <th>Alamat</th>
                        <th>No Telepon</th>
                        <th width="105px">Action</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>


    @include('parts.suppliers.modal')
@endsection

@push('extraJS')
    <script type="text/javascript">
        $(function () {
            var table = $('.data-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('suppliers.index') }}",
                columnDefs: [{
                    width: "50px",
                    targets: 0
                } // 0 adalah index kolom 'id'
                ],
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center', orderable: false, searchable: false },
                    {
                        data: 'name', name: 'name',
                    },
                    { data: 'person_responsible', name: 'person_responsible' },
                    { data: 'address', name: 'address' },
                    { data: 'phone_number', name: 'phone_number' },
                    // { data: 'content', name: 'content' },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ]
            });

        });

        $(document).on("click", ".add", function () {
            $(".invalid-feedback").text("")
            $("#addModal").modal("show");

        });
        $(document).on("click", ".edit", function () {
            $(".invalid-feedback").text("")
            var id = $(this).data('id');
            var name = $(this).data('name');
            var person_responsible = $(this).data('person_responsible');
            var address = $(this).data('address');
            var phone_number = $(this).data('phone_number');
            var npwp = $(this).data('npwp');
            var account = $(this).data('account');

            // Ubah ini ke URL update sesuai route Anda
            var updateUrl = `/suppliers/${id}`; // Sesuaikan jika route Anda memiliki prefix lain
            $("#editModal form").attr("action", updateUrl);
            $("#npwp_edit").val(npwp);
            $("#account_edit").val(account);
            $("#name_edit").val(name);
            $("#person_responsible_edit").val(person_responsible);
            $("#address_edit").val(address) // trigger agar select2 update
            $("#phone_number_edit").val(phone_number) // trigger agar select2 update
            $("#editModal").modal("show");
        });


        $(document).on("click", ".delete", function () {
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
                        url: '/suppliers/' + id,
                        type: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (res) {
                            Swal.fire('Terhapus!', res.message, 'success');
                            $('.data-table').DataTable().ajax.reload();
                        },
                        error: function (xhr) {
                            console.log(xhr);
                            Swal.fire('Gagal!', 'Data gagal dihapus.', 'error');
                        }
                    });
                }
            });
        });
    </script>
@endpush
