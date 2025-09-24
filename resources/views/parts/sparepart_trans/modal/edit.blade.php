{{-- Bootstrap add --}}
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="editForm" action="" data-action="{{ url('/sparepart-trans/update/__ID__') }}" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" id="edit-id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="mb-3 col-sm-8">
                            <label for="location" class="form-label">Lokasi</label>
                            <select name="location_id" id="location_edit"
                                class="select2 form-control w-100 location @error('location_id') is-invalid @enderror"
                                required>
                                @foreach ($location as $loc)
                                    <option value="{{ $loc->id }}"
                                        {{ in_array($loc->id, old('location_id', [])) ? 'selected' : '' }}>
                                        {{ $loc->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('location_id')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-3 col-sm-4">
                            <label for="rak" class="form-label">Rak</label>
                            <select name="rak_id" id="rak_edit"
                                class="select2 form-control w-100 rak @error('rak_id') is-invalid @enderror" required>
                                @foreach ($rak as $r)
                                    <option value="{{ $r->id }}"
                                        {{ in_array($r->id, old('rak_id', [])) ? 'selected' : '' }}>
                                        {{ $r->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('rak_id')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-3 col-sm-12">
                            <label for="supplier" class="form-label">Supplier</label>
                            <select name="supplier_id" id="supplier_edit"
                                class="select2 form-control w-100 supplier @error('supplier_id') is-invalid @enderror"
                                required>
                                @foreach ($supplier as $sup)
                                    <option value="{{ $sup->id }}"
                                        {{ in_array($sup->id, old('supplier_id', [])) ? 'selected' : '' }}>
                                        {{ $sup->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('supplier_id')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-3 col-sm-6">
                            <label for="part_number_1" class="form-label">Part No 1</label>
                            <input type="text" name="part_number_1" placeholder="Masukkan part no 1"
                                id="part_number_1_edit" value="{{ old('part_number_1') }}"
                                class="form-control @error('part_number_1') is-invalid @enderror" required>
                            @error('part_number_1')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-3 col-sm-6">
                            <label for="part_number_2" class="form-label">Part No 2</label>
                            <input type="text" name="part_number_2" placeholder="Masukkan part no 2"
                                id="part_number_2_edit" value="{{ old('part_number_2') }}"
                                class="form-control @error('part_number_2') is-invalid @enderror">
                            @error('part_number_2')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-3 col-sm-12">
                            <label for="name" class="form-label">Deskripsi</label>
                            <textarea name="name" id="name_edit" placeholder="Deskripsi" class="form-control @error('name') is-invalid @enderror"
                                required>{{ old('name') }}</textarea>
                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-3 col-sm-12">
                            <label for="price" class="form-label">Harga</label>
                            <div class="input-group">
                                <span class="input-group-text">IDR</span>
                                <input type="text" name="price" placeholder="Harga" id="price_edit"
                                    value="{{ old('price') }}"
                                    class="rupiah form-control @error('price') is-invalid @enderror" required>
                            </div>
                            @error('price')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-3 col-sm-12">
                            <label for="qty" class="form-label">Quantity</label>
                            <input type="text" name="qty" placeholder="Quantity" id="qty_edit"
                                value="{{ old('qty') }}"
                                class="only-number form-control @error('qty') is-invalid @enderror" required>
                            @error('qty')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </form>

    </div>
</div>

@push('extraJS')
    <script>
        $(document).ready(function() {
            // Select2 init
            $('#editModal .select2.location').select2({
                dropdownParent: $('#editModal'),
                width: '100%',
                allowClear: true,
                theme: "bootstrap",
                placeholder: "Pilih Lokasi"
            });
            $('#editModal .select2.rak').select2({
                dropdownParent: $('#editModal'),
                width: '100%',
                allowClear: true,
                theme: "bootstrap",
                placeholder: "Pilih Rak"
            });
            $('#editModal .select2.supplier').select2({
                dropdownParent: $('#editModal'),
                width: '100%',
                allowClear: true,
                theme: "bootstrap",
                placeholder: "Pilih Suplier"
            });

            $('#part_number_2_edit').on('input', function() {
                const part1 = $('#part_number_1_edit').val().trim();
                const part2 = $(this).val().trim();

                if (part1 !== '' && part1 === part2) {
                    $(this).val('').addClass('is-invalid');

                    // Tampilkan pesan error
                    if ($('#error-part-number-2').length === 0) {
                        $(this).after(
                            '<div class="invalid-feedback d-block" id="error-part-number-2">Part No 2 tidak boleh sama dengan Part No 1.</div>'
                        );
                    } else {
                        $('#error-part-number-2').text('Part No 2 tidak boleh sama dengan Part No 1.')
                            .removeClass('d-none');
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Duplikat!',
                        text: 'Part No 2 tidak boleh sama dengan Part No 1.',
                        showConfirmButton: false,
                        timer: 2000
                    });
                } else {
                    $(this).removeClass('is-invalid');
                    $('#error-part-number-2').addClass('d-none');
                }
            });

            // Handle Add Form Submission
            $('#editForm').on('submit', function(e) {
                e.preventDefault();
                let form = $(this);
                let id = $('#edit-id').val();

                let priceInput = form.find('[name="price"]');
                let formattedPrice = priceInput.val();
                let plainPrice = parseInt(formattedPrice.toString().replace(/\D/g,
                    '')); // hilangkan Rp, titik, koma, dll
                priceInput.val(plainPrice);
                let data = form.serialize();

                clearErrors(form);

                $.ajax({
                    url: `/sparepart-trans/${id}`,
                    method: 'PUT',
                    data: data,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                }).done(function() {
                    $('#editModal').modal('hide');
                    form[0].reset();
                    form.find('.select2').val(null).trigger('change');
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: "Data berhasil diubah",
                        timer: 2000,
                        showConfirmButton: false
                    });
                    $('.data-table').DataTable().ajax.reload();
                }).fail(function(xhr) {
                    console.log(xhr);
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: "Data gagal diubah",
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
