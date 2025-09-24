@extends("template.master")

@section("content")
    @if ($canCreate)
        <x-primary-button class="mb-4" id="btn-tambah-penggunaan-oli">Tambah Penggunaan Oli</x-primary-button>
    @endif
    <div class="card">
        <div class="card-body">
            <table class="table table-striped data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Unit</th>
                        <th>Deskripsi</th>
                        <th>Mesin</th>
                        <th>Transmisi</th>
                        <th>Hidrolik</th>
                        <th>Gardan</th>
                        <th>Tanggal</th>
                        <th width="105px">Action</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modalTambahpakeoli" tabindex="-1" aria-labelledby="modalTambahOliLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('used-oils.store') }}" method="POST" id="form-tambah-pake-oli">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTambahOliLabel">Tambah Penggunaan Oli</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="unit-id" class="form-label">Unit</label>
                            <select class="form-select select2 unit @error('unit_id') is-invalid @enderror" id="unit-id"
                                name="unit_id" required>
                                <option value="">-- Pilih Unit --</option>
                                @foreach ($units as $unit)
                                    <option value="{{ $unit->id }}" {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
                                        {{ $unit->unit_code }}
                                    </option>
                                @endforeach
                            </select>

                            @error('unit_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="description"
                                name="description" value="{{ old('description') }}" required>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="row">
                            <div class="mb-3 col-md-6">
                                <label for="engine" class="form-label">Mesin (dalam liter)</label>
                                <input type="text" step="0.01"
                                    class="form-control @error('engine') is-invalid @enderror only-number" id="engine"
                                    name="engine" value="{{ old('engine') }}">
                                @error('engine')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="transmission" class="form-label">Transmisi (dalam liter)</label>
                                <input type="text" step="0.01"
                                    class="form-control @error('transmission') is-invalid @enderror only-number"
                                    id="transmission" name="transmission" value="{{ old('transmission') }}">
                                @error('transmission')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="hidraulic" class="form-label">Hidrolik (dalam liter)</label>
                                <input type="text" step="0.01"
                                    class="form-control @error('hidraulic') is-invalid @enderror only-number" id="hidraulic"
                                    name="hidraulic" value="{{ old('hidraulic') }}">
                                @error('hidraulic')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="gardan" class="form-label">Gardan (dalam liter)</label>
                                <input type="text" step="0.01"
                                    class="form-control @error('gardan') is-invalid @enderror only-number" id="gardan"
                                    name="gardan" value="{{ old('gardan') }}">
                                @error('gardan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="used-date" class="form-label">Tanggal</label>
                            <input type="date" step="0.01" class="form-control @error('total') is-invalid @enderror"
                                id="used-date" name="date" value="{{ old('date') }}" required>
                            @error('date')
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


    <div class="modal fade" id="modalEditpakeoli" tabindex="-1" aria-labelledby="modalEditOliLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="form-edit-pake-oli" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalEditOliLabel">Edit Oli</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="edit-id">
                        <div class="mb-3">
                            <label for="unit-id" class="form-label">Unit</label>
                            <select class="form-select select2 unit @error('unit_id') is-invalid @enderror"
                                id="edit-unit-id" name="unit_id" required>
                                <option value="">-- Pilih Unit --</option>
                                @foreach ($units as $unit)
                                    <option value="{{ $unit->id }}" {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
                                        {{ $unit->unit_code }}
                                    </option>
                                @endforeach
                            </select>

                            @error('unit_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                id="edit-description" name="description" value="{{ old('description') }}" required>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="row">
                            <div class="mb-3 col-md-6">
                                <label for="engine" class="form-label">Mesin (dalam liter)</label>
                                <input type="text" step="0.01"
                                    class="form-control @error('engine') is-invalid @enderror only-number" id="edit-engine"
                                    name="engine" value="{{ old('engine') }}">
                                @error('engine')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="transmission" class="form-label">Transmisi (dalam liter)</label>
                                <input type="text" step="0.01"
                                    class="form-control @error('transmission') is-invalid @enderror only-number"
                                    id="edit-transmission" name="transmission" value="{{ old('transmission') }}">
                                @error('transmission')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="hidraulic" class="form-label">Hidrolik (dalam liter)</label>
                                <input type="text" step="0.01"
                                    class="form-control @error('hidraulic') is-invalid @enderror only-number"
                                    id="edit-hidraulic" name="hidraulic" value="{{ old('hidraulic') }}">
                                @error('hidraulic')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="gardan" class="form-label">Gardan (dalam liter)</label>
                                <input type="text" step="0.01"
                                    class="form-control @error('gardan') is-invalid @enderror only-number" id="edit-gardan"
                                    name="gardan" value="{{ old('gardan') }}">
                                @error('gardan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="edit-used-date" class="form-label">Tanggal</label>
                            <input type="date" step="0.01" class="form-control @error('total') is-invalid @enderror"
                                id="edit-used-date" name="date" value="{{ old('date') }}" required>
                            @error('date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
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
                const modal = new bootstrap.Modal(document.getElementById('modalTambahpakeoli'));
                modal.show();
            @endif
        $(document).ready(function () {

            $(function () {
                var table = $('.data-table').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: "{{ route('used-oils.index') }}",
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
                        { data: 'unit', name: 'unit' },
                        { data: 'description', name: 'description' },
                        {
                            data: 'engine', name: 'engine', render: function (data) {
                                return (data ?? 0) + ' ℓ';
                            }
                        },
                        {
                            data: 'transmission', name: 'transmission', render: function (data) {
                                return (data ?? 0) + ' ℓ';
                            }
                        },
                        {
                            data: 'hidraulic', name: 'hidraulic', render: function (data) {
                                return (data ?? 0) + ' ℓ';
                            }
                        },
                        {
                            data: 'gardan', name: 'gardan', render: function (data) {
                                return (data ?? 0) + ' ℓ';
                            }
                        },
                        { data: 'date', name: 'date' },
                        { data: 'action', name: 'action', orderable: false, searchable: false },
                    ]
                });

            });

            $('#modalTambahpakeoli .select2.unit').select2({
                dropdownParent: $('#modalTambahpakeoli'),
                width: '100%',
                allowClear: true,
                theme: "bootstrap",
                placeholder: "Pilih Unit"
            });
            $('#modalEditpakeoli .select2.unit').select2({
                dropdownParent: $('#modalEditpakeoli'),
                width: '100%',
                allowClear: true,
                theme: "bootstrap",
                placeholder: "Pilih Unit"
            });

            $('#form-tambah-pake-oli').on("submit", function (e) {
                e.preventDefault();

                let formData = $(this).serialize();
                console.log(formData);

                $.post({
                    url: "{{ route('used-oils.store') }}",
                    type: "POST",
                    data: formData,
                    success: function (res) {
                        $('#modalTambahpakeoli').modal('hide');
                        $('.data-table').DataTable().ajax.reload();
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Penggunaan Oli berhasil ditambahkan',
                            timer: 2000,
                            showConfirmButton: false
                        });
                        $('#unit-id').val('');
                        $('#description').val('');
                        $('#engine').val('');
                        $('#transmission').val('');
                        $('#hidraulic').val('');
                        $('#used-date').val('');
                        $('#used-date').val('');
                    },
                    error: function (xhr) {
                        console.log(xhr);
                        handleValidationErrors(xhr, $('#form-tambah-pake-oli'));
                        if (xhr.status === 422) {
                            let response = xhr.responseJSON;

                            if (response?.errors) {
                            } else if (response?.message) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal!',
                                    text: response.message
                                });
                            } else {
                                // Default
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal!',
                                    text: 'Data tidak valid.'
                                });
                            }
                        } else {
                            // Error selain 422 (misal 500)
                            Swal.fire({
                                icon: 'error',
                                title: 'Terjadi Kesalahan!',
                                text: 'Silakan coba lagi nanti.'
                            });
                        }

                    }
                });
            });

            let routeUpdateLocation = "{{ route('used-oils.update', ':id') }}";
            let routeDeleteLocation = "{{ route('used-oils.destroy', ':id') }}";

            $(document).on('click', '.edit', function () {
                let id = $(this).data('id');
                let unit_id = $(this).data('unit_id');
                let description = $(this).data('description');
                let engine = $(this).data('engine');
                let transmission = $(this).data('transmission');
                let hidraulic = $(this).data('hidraulic');
                let gardan = $(this).data('gardan');
                let date = $(this).data('date');

                $('#edit-id').val(id);
                $('#edit-unit-id').val(unit_id).trigger("change");
                $('#edit-description').val(description);
                $('#edit-engine').val(engine);
                $('#edit-transmission').val(transmission);
                $('#edit-hidraulic').val(hidraulic);
                $('#edit-gardan').val(gardan);
                $('#edit-used-date').val(date);

                clearFormErrors('#form-edit-pake-oli');

                let updateUrl = routeUpdateLocation.replace(':id', id);

                $('#form-edit-pake-oli').attr('action', updateUrl);

                const modal = new bootstrap.Modal(document.getElementById('modalEditpakeoli'));
                modal.show();
            });


            $('#form-edit-pake-oli').on("submit", function (e) {
                e.preventDefault();


                let formData = $(this).serialize();
                let updateUrl = $(this).attr('action');
                console.log(updateUrl);

                $.ajax({
                    url: updateUrl,
                    type: 'POST',
                    data: formData,
                    success: function (res) {
                        $('#modalEditpakeoli').modal('hide');
                        $('.data-table').DataTable().ajax.reload();
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Penggunaan Oli berhasil diperbarui',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    },
                    error: function (xhr) {
                        handleValidationErrors(xhr, $('#form-edit-pake-oli'));
                        if (xhr.status === 422) {
                            let response = xhr.responseJSON;

                            if (response?.errors) {
                            } else if (response?.message) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal!',
                                    text: response.message
                                });
                            } else {
                                // Default
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal!',
                                    text: 'Data tidak valid.'
                                });
                            }
                        } else {
                            // Error selain 422 (misal 500)
                            Swal.fire({
                                icon: 'error',
                                title: 'Terjadi Kesalahan!',
                                text: 'Silakan coba lagi nanti.'
                            });
                        }

                    }
                });
            });

            $('#btn-tambah-penggunaan-oli').on('click', function () {
                $('#modalTambahpakeoli').modal('show');
                clearFormErrors('#form-tambah-pake-oli');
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
                                    text: 'Penggunaan Oli berhasil dihapus',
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
