{{-- Bootstrap add --}}
<div class="modal fade" id="lookbookModalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('logbooks.update', ['logbook' => '__ID__']) }}" id="lookbookFormEdit" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Loog Book</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="mb-3 col-sm-12">
                            <label for="used-date" class="form-label">Tanggal</label>
                            <input type="date" step="0.01"
                                class="form-control @error('total') is-invalid @enderror" id="date_edit" name="date"
                                value="{{ old('date') }}" required>
                            @error('date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3 col-sm-12">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description_edit" name="description"
                                rows="4" required>{{ old('description') }}</textarea>
                            @error('description')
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
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Handle Add Form Submission
            $('#lookbookModalEdit form').on('submit', function(e) {
                e.preventDefault();
                let form = $(this);
                let url = form.attr('action');
                let date = $('#lookbookFormEdit #date_edit').val();
                let description = $('#lookbookFormEdit #description_edit').val();
                clearErrors(form);

                $.ajax({
                        method: 'PUT',
                        url: url,
                        data: {
                            date: date,
                            description: description,
                        },
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    })
                    .done(function(res) {
                        console.log(res);

                        $('#lookbookModalEdit').modal('hide');
                        form[0].reset();
                        $('.data-table').DataTable().ajax.reload();

                        if (res.status === 1) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: res.text,
                                timer: 2000,
                                showConfirmButton: false
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: res.text,
                                showConfirmButton: true
                            });
                        }
                    })
                    .fail(function(xhr) {
                        console.error("AJAX Error:", xhr);

                        handleValidationErrors(xhr, form);

                        let errorMessage = 'Terjadi kesalahan saat menyimpan data.';

                        if (xhr.responseJSON && xhr.responseJSON.text) {
                            errorMessage = xhr.responseJSON.text;
                        } else if (xhr.status === 500) {
                            errorMessage = 'Server error (500). Silakan hubungi admin.';
                        } else if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            // Ambil pesan error pertama dari validasi
                            const firstErrorKey = Object.keys(xhr.responseJSON.errors)[0];
                            errorMessage = xhr.responseJSON.errors[firstErrorKey][0];
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: errorMessage,
                            timer: 2500,
                            showConfirmButton: false
                        });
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
