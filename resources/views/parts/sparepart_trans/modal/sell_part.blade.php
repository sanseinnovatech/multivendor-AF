{{-- Bootstrap add --}}
<div class="modal fade" id="sellModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('post-sell-sparepart') }}" id="sellForm" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Use Sparepart</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="mb-3 col-sm-12">
                            <label for="unit_id" class="form-label">Equipment</label>
                            <select name="unit_id" id="unit_id"
                                class="select2 form-control w-100 unit-id @error('unit_id') is-invalid @enderror"
                                required>
                                @foreach ($unit as $u)
                                    <option value="{{ $u->id }}"
                                        {{ in_array($u->id, old('unit_id', [])) ? 'selected' : '' }}>
                                        {{ $u->unit_code }}
                                    </option>
                                @endforeach
                            </select>
                            @error('unit_id')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-3 col-sm-6">
                            <label for="qty" class="form-label">Quantity</label>
                            <input type="text" name="qty" placeholder="Quantity" id="qty"
                                value="{{ old('qty') }}"
                                class="only-number form-control @error('qty') is-invalid @enderror" required>
                            @error('qty')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <input type="hidden" name="sparepart_id" class="sparepart_id" id="">

                        <div class="mb-3 col-sm-6">
                            <label for="used-date" class="form-label">Tanggal</label>
                            <input type="date" step="0.01"
                                class="form-control @error('total') is-invalid @enderror" id="used-date" name="date"
                                value="{{ old('date') }}" required>
                            @error('date')
                                <div class="invalid-feedback">{{ $message }}</div>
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
            $('#sellModal .select2.unit-id').select2({
                dropdownParent: $('#sellModal'),
                width: '100%',
                allowClear: true,
                theme: "bootstrap",
                placeholder: "Pilih Unit"
            });

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Handle Add Form Submission
            $('#sellModal form').on('submit', function(e) {
                e.preventDefault();
                let form = $(this);
                let url = form.attr('action');
                let data = form.serialize();

                clearErrors(form);

                $.post(url, data)
                    .done(function() {
                        $('#sellModal').modal('hide');
                        form[0].reset();
                        form.find('.select2').val(null).trigger('change');
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: "Pengajuan Sell Sparepart Berhasil",
                            timer: 2000,
                            showConfirmButton: false
                        });
                        $('.data-table').DataTable().ajax.reload();
                        // Tambahkan: reload table atau tampilkan notifikasi sukses
                    })
                    .fail(function(xhr) {
                        console.log(xhr);
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: "Data gagal ditambah",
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
