@extends("template.master")

@section("content")
    @if ($canCreate)
        <x-primary-button class="mb-4" id="btn-tambah-oli">Tambah Oli</x-primary-button>
    @endif
    <div class="card">
        <div class="card-body">
             <table class="table table-striped data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Lokasi</th>
                        <th>Harga</th>
                        <th width="105px">Action</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modalTambaholi" tabindex="-1" aria-labelledby="modalTambahOliLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('oils.store') }}" method="POST" id="form-tambah-oli">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTambahOliLabel">Tambah Oli</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="oil-name" class="form-label">Nama Oli</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="oil-name"
                                name="name" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="oil-total" class="form-label">Harga</label>
                            <input type="text" step="0.01" class="form-control @error('total') is-invalid @enderror rupiah"
                                id="oil-total" name="total" value="{{ old('total') }}" required>
                            @error('total')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="location-id" class="form-label">Lokasi</label>
                            <select class="form-select select2 locationn @error('location_id') is-invalid @enderror" id="location-id"
                                name="location_id" required {{ count($locations) === 1 ? 'readonly disabled' : '' }}>

                                @if(count($locations) > 1 || count($locations) === 0)
                                    <option value="">-- Pilih Lokasi --</option>
                                @endif

                                @foreach ($locations as $location)
                                    <option value="{{ $location->id }}" {{ old('location_id') == $location->id ? 'selected' : '' }}>
                                        {{ $location->name }}
                                    </option>
                                @endforeach
                            </select>

                            {{-- Kirim nilai location_id jika select-nya disabled --}}
                            @if(count($locations) === 1)
                                <input type="hidden" name="location_id" value="{{ $locations->first()->id }}">
                            @endif

                            @error('location_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" id="submit-tambah" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <div class="modal fade" id="modalEditoli" tabindex="-1" aria-labelledby="modalEditOliLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="form-edit-oli" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalEditOliLabel">Ubah Oli</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="edit-id">
                        <div class="mb-3">
                            <label for="edit-name" class="form-label">Nama Oli</label>
                            <input type="text" class="form-control" id="edit-name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit-total" class="form-label">Harga</label>
                            <input type="text" step="0.01" class="form-control rupiah" id="edit-total" name="total" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit-location-id" class="form-label">Lokasi</label>
                            <select class="form-select select2 locationn" id="edit-location-id" name="location_id" required>
                                <option value="">-- Pilih Lokasi --</option>
                                @foreach ($locations as $location)
                                    <option value="{{ $location->id }}">{{ $location->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" id="submit-edit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <form id="form-delete-oli" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>

@endsection



@push("extraJS")
    <script type="text/javascript">

        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 2000
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') }}'
            });
        @endif

            @if ($errors->any())
                const modal = new bootstrap.Modal(document.getElementById('modalTambaholi'));
                modal.show();
            @endif
        $(document).ready(function () {

        $(function () {
            var table = $('.data-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('oils.index') }}",
                columnDefs: [
                    { width: "50px", targets: 0 }
                ],
                columns: [
                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        className: 'text-center',
                        orderable: false,
                        searchable: false
                    },
                    { data: 'name', name: 'name' },
                    { data: 'location', name: 'location' },
                    { data: 'total', name: 'total' ,className:"rupiah", render: function (data) {
                        // return data;
                            return "Rp "+(data.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.'));
                        }},
                    { data: 'action', name: 'action', orderable: false, searchable: false },
                ]
            });

        });



        $('#form-tambah-oli').on("submit", function (e) {
            e.preventDefault();

            let formData = $(this).serialize();
            console.log(formData);

            $.ajax({
                url: "{{ route('oils.store') }}",
                type: "POST",
                data: formData,
                success: function (res) {
                    $('#modalTambaholi').modal('hide');
                    $('.data-table').DataTable().ajax.reload();
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Lokasi berhasil ditambahkan',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    $('#oil-name').val('');
                    $('#oil-total').val('');
                    @if(count($locations) > 1)
                        $('#location-id').val('');
                    @endif
                },
                error: function (xhr) {
                    handleValidationErrors(xhr, $('#form-tambah-oli'));

                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Harap periksa kembali input Anda.'
                    });
                }
            });
        });

        let routeUpdateLocation = "{{ route('oils.update', ':id') }}";
        let routeDeleteLocation = "{{ route('oils.destroy', ':id') }}";

        $(document).on('click', '.edit', function () {
            let id = $(this).data('id');
            let name = $(this).data('name');
            let total = $(this).data('total');
            let location_id = $(this).data('location');

            $('#edit-id').val(id);
            $('#edit-name').val(name);
            $('#edit-total').val(total);
            $('#edit-location-id').val(location_id).trigger('change');

            clearFormErrors('#form-edit-oli');

            let updateUrl = routeUpdateLocation.replace(':id', id);

            $('#form-edit-oli').attr('action', updateUrl);

            const modal = new bootstrap.Modal(document.getElementById('modalEditoli'));
            modal.show();
        });

        $('#form-edit-oli').on("submit", function (e) {
            e.preventDefault();


            let formData = $(this).serialize();
            let updateUrl = $(this).attr('action');
            console.log(updateUrl);

            $.ajax({
                url: updateUrl,
                type: 'POST',
                data: formData,
                success: function (res) {
                    $('#modalEditoli').modal('hide');
                    $('.data-table').DataTable().ajax.reload();
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Lokasi berhasil diperbarui',
                        timer: 2000,
                        showConfirmButton: false
                    });
                },
                error: function (xhr) {
                    handleValidationErrors(xhr, $('#form-edit-oli'));

                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Harap periksa kembali input Anda.'
                    });
                }
            });
        });

            $('#btn-tambah-oli').on('click', function () {
                $('#modalTambaholi').modal('show');
                clearFormErrors('#form-tambah-oli');
            });
             $('#modalTambaholi .select2.locationn').select2({
                dropdownParent: $('#modalTambaholi'),
                width: '100%',
                allowClear: true,
                theme: "bootstrap",
                placeholder: "Pilih Lokasi"
        });

        $('#modalEditoli .select2.locationn').select2({
                dropdownParent: $('#modalEditoli'),
                width: '100%',
                allowClear: true,
                theme: "bootstrap",
                placeholder: "Pilih Lokasi"
        });


        $(document).on('click', '.delete', function () {
            let id = $(this).data('id');

            Swal.fire({
                title: 'Yakin ingin menghapus lokasi ini?',
                text: "Data tidak dapat dikembalikan setelah dihapus.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e3342f',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    const deleteUrl = routeDeleteLocation.replace(':id', id);

                    $.ajax({
                        url: deleteUrl,
                        type: 'POST',
                        data: {
                            _method: 'DELETE',
                            _token: '{{ csrf_token() }}'
                        },
                        success: function () {
                            $('.data-table').DataTable().ajax.reload();
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: 'Lokasi berhasil dihapus',
                                timer: 2000,
                                showConfirmButton: false
                            });
                        },
                        error: function (xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: xhr.responseJSON?.message ?? 'Data tidak bisa dihapus karena sedang digunakan.'
                            });
                        }
                    });
                }
            });
        });

        function clearFormErrors(formSelector) {
            $(formSelector).find('.is-invalid').removeClass('is-invalid');
            $(formSelector).find('.invalid-feedback').remove();
        }

        function handleValidationErrors(xhr, form) {
            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                console.log(errors);
                for (let field in errors) {
                    let input = form.find(`[name="${field}"]`);
                    if (input.length === 0 && field.includes('.')) {
                        // For array fields like roles[0]
                        let nameAttr = field.replace(/\.\d+/, '[]');
                        input = form.find(`[name="${nameAttr}"]`);
                    }
                    input.addClass('is-invalid');
                    input.after(`<div class="invalid-feedback d-block">${errors[field][0]}</div>`);
                }
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Terjadi kesalahan pada server.'
                });
            }
        }

        });

    </script>
@endpush
