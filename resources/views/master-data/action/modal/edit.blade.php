<div class="modal fade" id="modalEditAction" tabindex="-1" aria-labelledby="modalEditActionLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="formEditAction">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Ubah Action</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="edit-id" name="id">
                    <div class="mb-3">
                        <label for="name" class="form-label">Kelompok action</label>
                        <select name="parent_menu" id="edit_parent_name" class="form-control" required>
                            <option value="">Pilih Kelompok Action</option>
                            <option value="Master Data">Master Data</option>
                            <option value="MAMI">MAMI</option>
                            <option value="PAPI">PAPI</option>
                            <option value="Ema">Ema</option>
                            <option value="Profile">Profil</option>

                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit-name" class="form-label">Nama Action</label>
                        <input type="text" name="name" id="edit-name" class="form-control" placeholder="Nama action">
                    </div>
                    <div class="mb-3">
                        <label for="edit-base_url" class="form-label">Base URL</label>
                        <input type="text" name="base_url" id="edit-base_url" class="form-control"
                            placeholder="Contoh: Admin">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>
