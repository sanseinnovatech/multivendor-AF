@php
    $isAdmin = strtolower(auth()->user()->role->role) == 'admin';
    $selectedId = old('location_id', auth()->user()->location_id);
@endphp
{{-- Bootstrap add --}}
<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <form action="{{ route('parts-request.store') }}" id="addForm" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Part Request</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="location" class="form-label">Lokasi</label>
                        <select name="location_id" id="location"
                            class="select2 form-control w-100 location @error('location_id') is-invalid @enderror"
                            required>
                            <option value=""></option>
                            @if ($isAdmin)
                                @foreach ($location as $loc)
                                    <option value="{{ $loc->id }}"
                                        {{ $loc->id == old('location_id') ? 'selected' : '' }}>
                                        {{ $loc->name }}
                                    </option>
                                @endforeach
                            @else
                                <option value="{{ auth()->user()->location_id }}" selected>
                                    {{ auth()->user()->location->name }}
                                </option>
                            @endif

                        </select>
                        @error('location_id')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-control" required>
                            <option value="pending">Pending</option>
                            <option value="ongoing">On Going</option>
                            <option value="completed">Completed</option>
                            <option value="rejected">Rejected</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="mb-3 comment ">
                        <label for="komentar" class="form-label">Komentar</label>
                        <textarea name="status_comment" id="komentar" class="form-control @error('status_comment') is-invalid @enderror"
                            placeholder="Komentar" rows="3">{{ old('status_comment') }}</textarea>

                        @error('status_comment')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <label for="" class="form-label">Sparepart</label>
                    <div class="form-container">
                        <div class="d-md-flex align-items-start form-row-item mb-2">
                            <div class="row flex-1 w-100">
                                <div class="col-md-4">
                                    <select name="sparepart[]" class="select2 form-control w-100 sparepart" required>
                                        <option value=""></option>
                                        @foreach ($sparepart as $loc)
                                            <option value="{{ $loc->id }}">{{ $loc->name }} -
                                                {{ $loc->location->name }} </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <x-text-input type="text" class="name" readonly placeholder="Name" />
                                </div>
                                <div class="col-md-4">
                                    <x-text-input type="text" name="quantity[]" class="only-number"
                                        placeholder="Quantity" required />
                                </div>
                            </div>
                            <div class="col-md-1 ms-3">
                                <button type="button" class="btn btn-danger remove-row"><i
                                        class="fa fa-trash"></i></button>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Tambah -->
                    <button type="button" id="" class="add-row-btn btn btn-primary mt-3">+ Tambah
                        Baris</button>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>



{{-- Bootstrap add --}}
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <form action="{{ route('users.update', ['user' => '__ID__']) }}" method="POST" id="editForm">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Ubah Part Request</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">

                    <div class="mb-3">
                        <label for="location" class="form-label">Lokasi</label>
                        <select name="location_id" id="location_edit"
                            class="select2 form-control w-100 location @error('location_id') is-invalid @enderror"
                            required>
                            <option value=""></option>
                            @if ($isAdmin)
                                @foreach ($location as $loc)
                                    <option value="{{ $loc->id }}"
                                        {{ $loc->id == old('location_id') ? 'selected' : '' }}>
                                        {{ $loc->name }}
                                    </option>
                                @endforeach
                            @else
                                <option value="{{ auth()->user()->location_id }}" selected>
                                    {{ auth()->user()->location->name }}
                                </option>
                            @endif

                        </select>
                        @error('location_id')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status_edit" class="form-control" required>
                            <option value="pending">Pending</option>
                            <option value="ongoing">On Going</option>
                            <option value="completed">Completed</option>
                            <option value="rejected">Rejected</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="mb-3 comment ">
                        <label for="komentar" class="form-label">Komentar</label>
                        <textarea name="status_comment" id="komentar" class="form-control @error('status_comment') is-invalid @enderror"
                            placeholder="Komentar" rows="3">{{ old('status_comment') }}</textarea>

                        @error('status_comment')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <label for="" class="form-label">Sparepart</label>
                    <div class="form-container">

                    </div>

                    <!-- Tombol Tambah -->
                    <button type="button" class="add-row-btn btn btn-primary mt-3">+ Tambah Baris</button>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<template id="sparepart-template">
    <div class="d-md-flex align-items-start form-row-item mb-2">
        <div class="row flex-1 w-100">
            <div class="col-md-4">
                <select name="sparepart[]" class=" form-control w-100 " required>
                    <option value=""></option>
                    @foreach ($sparepart as $loc)
                        <option value="{{ $loc->id }}">{{ $loc->name }} - {{$loc->location->name}}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <input type="text" class="form-control name" readonly placeholder="Name">
            </div>
            <div class="col-md-4">
                <input type="text" class="form-control only-number" name="quantity[]" required
                    placeholder="Quantity">
            </div>
        </div>
        <div class="col-md-1 ms-3">
            <button type="button" class="btn btn-danger remove-row"><i class="fa fa-trash"></i></button>
        </div>
    </div>
</template>


@push('extraJS')
    <script>
        $(document).ready(function() {
            // Select2 init
            $(".comment").hide();
            $('#addModal .select2.location').select2({
                dropdownParent: $('#addModal'),
                width: '100%',
                allowClear: true,
                placeholder: "Pilih Lokasi",
                theme: "bootstrap"
            });
            $('#editModal .select2.location').select2({
                dropdownParent: $('#editModal'),
                width: '100%',
                allowClear: true,
                placeholder: "Pilih Lokasi",
                theme: "bootstrap"
            });

            $('#addModal .select2.sparepart').select2({
                dropdownParent: $('#addModal'),
                width: '100%',
                allowClear: true,
                placeholder: "Pilih Sparepart",
                theme: "bootstrap"
            });
            $('#editModal .select2.sparepart').select2({
                dropdownParent: $('#editModal'),
                width: '100%',
                allowClear: true,
                placeholder: "Pilih Sparepart",
                theme: "bootstrap"
            });

            $('.add-row-btn').on('click', function() {
                const template = $('#sparepart-template').html();
                const $element = $(template);

                // Tambahkan ke container
                $(this).parent().find('.form-container').append($element);
                $element.find('select').addClass("select2")
                // Re-inisialisasi select2 hanya pada select baru
                $element.find('select.select2').select2({
                    theme: "bootstrap",
                    dropdownParent: $(this).parent(),
                    width: '100%',
                    allowClear: true,
                    placeholder: "Pilih Sparepart",
                    theme: "bootstrap"
                });
                updateSparepartOptions(this)
            });

            // Hapus baris
            $(document).on('click', '.remove-row', function() {
                if ($('.form-row-item').length > 1) {
                    $(this).closest('.form-row-item').remove();
                } else {
                    alert("Minimal satu baris harus ada.");
                }
                updateSparepartOptions(this)
            });

            // Isi otomatis nama sparepart dari label select
            $(document).on('change', "[name='sparepart[]']", function() {
                const selectedText = $(this).find("option:selected").text();
                $(this).closest('.row').find('.name').val(selectedText);
                updateSparepartOptions(this);
            });
            $(document).on('change', "[name='status']", function() {
                const selectedText = $(this).find("option:selected").text();
                const val = $(this).val();
                if (val == "rejected") {
                    $(this).parent().parent().find(".comment").show();
                } else {
                    $(this).parent().parent().find(".comment").hide();
                }
            });

            function updateSparepartOptions(el) {
                const id = el.closest(".modal").id;
                const selected = [];
                $(id+' select[name="sparepart[]"]').each(function() {
                    const val = $(this).val();
                    if (val) selected.push(val);
                });
                $(id+' select[name="sparepart[]"]').each(function() {
                    const current = $(this).val();
                    $(this).find('option').each(function() {
                        $(this).prop('disabled', false);
                        const optionVal = $(this).val();
                        if (optionVal && optionVal !== current && selected.includes(optionVal)) {
                            $(this).prop('disabled', true);
                        }
                    });
                });
            }
            // Handle Add Form Submission
            $('#addForm').on('submit', function(e) {
                e.preventDefault();
                let form = $(this);
                let url = form.attr('action');
                let data = form.serialize();

                clearErrors(form);

                $.post(url, data)
                    .done(function() {
                        $('#addModal').modal('hide');
                        form[0].reset();
                        form.find('.select2').val(null).trigger('change');
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: "Part Request berhasil ditambah",
                            timer: 2000,
                            showConfirmButton: false
                        });
                        $('.data-table').DataTable().ajax.reload();
                        $('#addForm').reset()
                        // Tambahkan: reload table atau tampilkan notifikasi sukses
                    })
                    .fail(function(xhr) {
                        console.log(xhr);
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: "Part Request gagal ditambah",
                            timer: 2000,
                            showConfirmButton: false
                        });
                        handleValidationErrors(xhr, form);
                    });
            });

            // Handle Edit Form Submission
            $('#editForm').on('submit', function(e) {
                e.preventDefault();
                let form = $(this);
                let userId = form.attr('action').replace('__ID__', form.data('id'));
                let data = form.serialize();

                clearErrors(form);

                $.ajax({
                    url: userId,
                    method: 'PUT',
                    data: data,
                }).done(function() {
                    $('#editModal').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: "Part Request berhasil diubah",
                        timer: 2000,
                        showConfirmButton: false
                    });
                    $('.data-table').DataTable().ajax.reload();
                    // reload table or show success
                }).fail(function(xhr) {
                    console.log(xhr);
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: "Part Request gagal diubah",
                        timer: 2000,
                        showConfirmButton: false
                    });
                    handleValidationErrors(xhr, form);
                });
            });

            // Utility: Clear old validation
            function clearErrors(form) {
                form.find('.is-invalid').removeClass('is-invalid');
                form.find('.invalid-feedback').remove();
            }

            // Utility: Handle validation from API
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
                }
            }
        });
    </script>
@endpush
