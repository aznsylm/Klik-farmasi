<!-- Modal Edit User -->
<div class="modal fade" id="modalEditUser" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST" id="editUserForm" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header bg-primary">
                <h5 class="modal-title text-white">Edit <span id="editUserRoleTitle"></span></h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group" id="editRoleSelectGroup">
                            <label class="small font-weight-bold">Peran Staf <span class="text-danger">*</span></label>
                            <select class="form-control" name="role" id="editUserRoleSelect"
                                    onchange="togglePuskesmasByRole(this.value, 'editPuskesmasGroup', 'editUserPuskesmas')">
                                <option value="admin">Admin Puskesmas</option>
                                <option value="mahasiswa">Mahasiswa Peneliti (Lintas Puskesmas)</option>
                            </select>
                        </div>
                        <input type="hidden" name="role" id="editUserRoleHidden" disabled>

                        <div class="form-group">
                            <label class="small font-weight-bold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" id="editUserName" minlength="2" maxlength="100" required>
                        </div>
                        <div class="form-group">
                            <label class="small font-weight-bold">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="email" id="editUserEmail" required>
                        </div>
                        <div class="form-group">
                            <label class="small font-weight-bold">Nomor WhatsApp <span class="text-danger">*</span></label>
                            <input type="tel" inputmode="numeric" pattern="[0-9+]*" maxlength="15"
                                   class="form-control" name="nomor_hp" id="editUserPhone"
                                   oninput="formatPhoneInput(this)" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group" id="editPuskesmasGroup">
                            <label class="small font-weight-bold">Puskesmas <span class="text-danger">*</span></label>
                            <select class="form-control" name="puskesmas" id="editUserPuskesmas">
                                <option value="">Pilih Puskesmas</option>
                                @foreach (($puskesmasList ?? \App\Models\Puskesmas::orderBy('name')->get()) as $pkm)
                                    <option value="{{ $pkm->slug }}">{{ $pkm->name }}{{ !$pkm->is_active ? ' (Nonaktif)' : '' }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="small font-weight-bold">Jenis Kelamin</label>
                            <select class="form-control" name="jenis_kelamin" id="editUserGender">
                                <option value="">Pilih jenis kelamin</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="small font-weight-bold">Usia (Tahun)</label>
                            <input type="number" class="form-control" name="usia" id="editUserAge" min="1" max="120">
                        </div>
                        <div class="form-group mb-0">
                            <label class="small font-weight-bold">Kata Sandi Baru (Opsional)</label>
                            <div class="input-group">
                                <input type="password" class="form-control" name="password" id="editPasswordInput"
                                       minlength="8" placeholder="Kosongkan jika tidak diubah">
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-outline-secondary"
                                            onclick="togglePassword('editPasswordInput')"
                                            aria-label="Tampilkan kata sandi">
                                        <i class="fas fa-eye-slash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Konfirmasi Hapus User -->
<div class="modal fade" id="modalDeleteUser" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <form method="POST" id="deleteUserForm" class="modal-content">
            @csrf
            @method('DELETE')
            <div class="modal-header bg-danger">
                <h5 class="modal-title text-white">Hapus Pengguna</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body small">
                <p class="mb-2">Anda yakin ingin menghapus akun <strong id="delUserName"></strong> (<span id="delUserRoleText"></span>)?</p>
                <div id="delUserClinicalWarn" class="alert alert-warning py-2 mb-0 d-none">
                    Akun ini memiliki <strong id="delUserClinicalCount"></strong> riwayat data klinis (TD/Monitoring) yang akan ikut terhapus permanen.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
            </div>
        </form>
    </div>
</div>
