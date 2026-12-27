<!-- Modal Detail User -->
<div class="modal fade" id="modalDetailUser" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title text-white">Detail <span id="detailUserRole"></span></h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom">
                    <h5 id="detailUserName" class="font-weight-bold mb-0"></h5>
                    <span class="badge badge-primary" id="detailUserRoleBadge"></span>
                </div>
                <table class="table table-sm table-borderless mb-0">
                    <tr id="detailKodeRow" class="d-none">
                        <th style="width: 38%;">Kode Peserta</th>
                        <td><code id="detailUserKode"></code></td>
                    </tr>
                    <tr id="detailRctRow" class="d-none">
                        <th>Kelompok Pasien</th>
                        <td id="detailUserRct"></td>
                    </tr>
                    <tr><th style="width: 38%;">Email</th><td id="detailUserEmail"></td></tr>
                    <tr><th>Nomor WhatsApp</th><td id="detailUserPhone"></td></tr>
                    <tr><th>Puskesmas</th><td id="detailUserPuskesmas"></td></tr>
                    <tr><th>Jenis Kelamin</th><td id="detailUserGender"></td></tr>
                    <tr><th>Usia</th><td id="detailUserAge"></td></tr>
                    <tr><th>Terdaftar</th><td id="detailUserCreated"></td></tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
