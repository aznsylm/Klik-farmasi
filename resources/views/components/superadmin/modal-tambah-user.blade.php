<!-- Modal Tambah {{ ucfirst($role) }} -->
<div class="modal fade" id="modalTambah{{ ucfirst($role) }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="{{ route('superadmin.storeUser') }}" class="modal-content">
            @csrf
            @if ($role === 'pasien')
                <input type="hidden" name="role" value="pasien">
            @endif
            <div class="modal-header bg-primary">
                <h5 class="modal-title text-white">Tambah {{ $role === 'admin' ? 'Staf (Admin / Mahasiswa)' : 'Pasien' }}</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        @if ($role !== 'pasien')
                            <div class="form-group">
                                <label class="small font-weight-bold">Peran Staf <span class="text-danger">*</span></label>
                                <select class="form-control" name="role" id="addRoleSelect{{ ucfirst($role) }}"
                                        onchange="togglePuskesmasByRole(this.value, 'addPuskesmasGroup{{ ucfirst($role) }}', 'addPuskesmasSelect{{ ucfirst($role) }}')" required>
                                    <option value="admin">Admin Puskesmas</option>
                                    <option value="mahasiswa">Mahasiswa Peneliti (Lintas Puskesmas)</option>
                                </select>
                            </div>
                        @endif
                        <div class="form-group">
                            <label class="small font-weight-bold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" minlength="2" maxlength="100"
                                   placeholder="Contoh: apt. Nurul Kusuma, M.Farm" required>
                        </div>
                        <div class="form-group">
                            <label class="small font-weight-bold">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="email" placeholder="nama@email.com" required>
                        </div>
                        <div class="form-group">
                            <label class="small font-weight-bold">Nomor WhatsApp <span class="text-danger">*</span></label>
                            <input type="tel" inputmode="numeric" pattern="[0-9+]*" maxlength="15"
                                   class="form-control" name="nomor_hp"
                                   placeholder="081234567890 atau 6281234567890"
                                   oninput="formatPhoneInput(this)" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group" id="addPuskesmasGroup{{ ucfirst($role) }}">
                            <label class="small font-weight-bold">Puskesmas <span class="text-danger">*</span></label>
                            <select class="form-control" name="puskesmas" id="addPuskesmasSelect{{ ucfirst($role) }}" required>
                                <option value="">Pilih Puskesmas</option>
                                @foreach (($puskesmasList ?? \App\Models\Puskesmas::orderBy('name')->get()) as $pkm)
                                    <option value="{{ $pkm->slug }}">{{ $pkm->name }}{{ !$pkm->is_active ? ' (Nonaktif)' : '' }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="small font-weight-bold">Jenis Kelamin @if ($role === 'pasien')<span class="text-danger">*</span>@endif</label>
                            <select class="form-control" name="jenis_kelamin" {{ $role === 'pasien' ? 'required' : '' }}>
                                <option value="">Pilih jenis kelamin</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="small font-weight-bold">Usia (Tahun) @if ($role === 'pasien')<span class="text-danger">*</span>@endif</label>
                            <input type="number" class="form-control" name="usia"
                                   min="{{ $role === 'pasien' ? '1' : '17' }}" max="120"
                                   placeholder="{{ $role === 'pasien' ? 'Contoh: 45' : 'Opsional (17–120)' }}"
                                   {{ $role === 'pasien' ? 'required' : '' }}>
                        </div>
                        <div class="form-group mb-0">
                            <label class="small font-weight-bold">Kata Sandi <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" class="form-control" name="password"
                                       id="password{{ ucfirst($role) }}Input" minlength="8"
                                       placeholder="Minimal 8 karakter" required>
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-outline-secondary"
                                            onclick="togglePassword('password{{ ucfirst($role) }}Input')"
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
                <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>
