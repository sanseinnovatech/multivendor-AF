<div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="modalTambahRoleLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <form id="formEdit" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Ubah TBM</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="edit-id" id="edit-id">
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" name="name" id="edit-name" readonly required class="form-control"
                            placeholder="Masukkan nama">
                    </div>
                    <div class="row">
                        @php
                            $isAdmin = strtolower(auth()->user()->role->role) == "admin";
                            $location_id = auth()->user()->location_id;
                        @endphp
                        <div class="col-md-6 col-12">
                            <div class="mb-3">
                                <label for="location_id" class="form-label">Lokasi</label>
                                <select name="location_id" id="edit-location_id" class="form-control lokasi">
                                    @foreach ($location as $l)
                                        <option {{!$isAdmin && $location_id == $l ? "selected" : ""  }} value="{{$l->id}}">
                                            {{$l->name}}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6 col-12">
                            <div class="mb-3">
                                <label for="date" class="form-label">Tanggal</label>
                                <input type="datetime-local" name="date" id="edit-date" required class="form-control"
                                    placeholder="Masukkan nama">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="topic" class="form-label">Topik</label>
                        <textarea name="topic" class="form-control" rows="3" id="edit-topic"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Keterangan</label>
                        <textarea name="description" class="form-control" rows="3" id="edit-description"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 col-12 ">
                            <label for="description" class="form-label w-100">Peserta</label>
                            <div class="participant d-flex flex-column gap-2"></div>
                            <button type="button" class="btn btn-primary mt-4 add-participant"><i
                                    class="fa fa-plus"></i></button>
                        </div>
                        <div class="col-md-6 col-12 ">
                            <label for="description" class="form-label w-100">Gambar</label>
                            <div class="images d-flex flex-column gap-2"></div>
                            <button type="button" class="btn btn-primary mt-4 add-image"><i
                                    class="fa fa-plus"></i></button>
                        </div>
                    </div>
                    <table class="table table-striped mt-3">
                        <thead>
                            <tr>
                                <th>Path</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                    <div class="deleted-images"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>


@push("extraJS")
    <script>
        $(document).ready(function () {
            $('#formEdit').on('submit', function (e) {
                e.preventDefault();

                const form = $(this);
                const id = $(form).find("[name='edit-id']").val()
                console.log(id, "hh");
                const formData = new FormData(this);
                formData.append('_method', 'PUT');

                $.ajax({
                    url: 'stbm/' + id,
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        $('#modalEdit').modal('hide');
                        form.trigger("reset");

                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        });
                        console.log(response);
                        $('.data-table').DataTable().ajax.reload();
                    },
                    error: function (xhr) {
                        let message = xhr.responseJSON?.message || 'Terjadi kesalahan';
                        // Swal.fire({
                        //     icon: 'error',
                        //     title: 'Gagal Menyimpan',
                        //     text: message
                        // });
                        console.log(xhr);
                        handleValidationErrors(xhr, form);

                    }
                });
            });

        })
    </script>
@endpush
