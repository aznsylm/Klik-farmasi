<!-- Modal Tambah Pasien -->
<div class="modal fade" id="tambahPasienModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="{{ route('admin.addPasien') }}" class="modal-content" data-toast="true">
            @csrf
            <div class="modal-header bg-primary">
                <h5 class="modal-title text-white">Tambah Pasien</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="small font-weight-bold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" minlength="2" maxlength="100" required>
                        </div>
                        <div class="form-group">
                            <label class="small font-weight-bold">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="email" id="tambahEmail" required>
                            <div class="invalid-feedback" id="tambahEmailError"></div>
                        </div>
                        <div class="form-group">
                            <label class="small font-weight-bold">Nomor WhatsApp <span class="text-danger">*</span></label>
                            <input type="tel" inputmode="numeric" pattern="[0-9+]*" maxlength="15"
                                   class="form-control" name="nomor_hp" id="tambahNomorHp"
                                   placeholder="081234567890 atau 6281234567890"
                                   oninput="formatPhoneInput(this)" required>
                            <div class="invalid-feedback" id="tambahNomorHpError"></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        @if (auth()->user()->hasCrossPuskesmasAccess())
                            <div class="form-group">
                                <label class="small font-weight-bold">Puskesmas <span class="text-danger">*</span></label>
                                <select class="form-control" name="puskesmas" required>
                                    <option value="">Pilih Puskesmas</option>
                                    @foreach (($puskesmasList ?? \App\Models\Puskesmas::active()->orderBy('name')->get()) as $pkm)
                                        <option value="{{ $pkm->slug }}">{{ $pkm->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                        <div class="form-group">
                            <label class="small font-weight-bold">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select class="form-control" name="jenis_kelamin" required>
                                <option value="">Pilih jenis kelamin</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="small font-weight-bold">Usia (Tahun) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="usia" min="1" max="120" required>
                        </div>
                        <div class="form-group mb-0">
                            <label class="small font-weight-bold">Kata Sandi <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" class="form-control" name="password" id="passwordPasienInput"
                                       minlength="8" placeholder="Minimal 8 karakter" required>
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-outline-secondary"
                                            onclick="togglePassword('passwordPasienInput')" aria-label="Tampilkan kata sandi">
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
                <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>
