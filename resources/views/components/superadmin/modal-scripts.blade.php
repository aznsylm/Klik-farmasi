<script>
function formatPhoneInput(input) {
    let value = (input.value || '').replace(/[^0-9]/g, '');
    if (value.startsWith('0')) {
        value = '62' + value.substring(1);
    } else if (value.startsWith('8') && !value.startsWith('62')) {
        value = '62' + value;
    }
    if (value.length > 15) {
        value = value.substring(0, 15);
    }
    input.value = value;
}

function togglePuskesmasByRole(roleVal, groupId, selectId) {
    const group = document.getElementById(groupId);
    const sel = document.getElementById(selectId);
    if (!group || !sel) return;
    const isMhs = roleVal === 'mahasiswa';
    group.classList.toggle('d-none', isMhs);
    sel.required = !isMhs;
    if (isMhs) sel.value = '';
}

function roleLabelMap(role) {
    if (role === 'mahasiswa') return { title: 'Mahasiswa Peneliti', badge: 'badge-info' };
    if (role === 'admin') return { title: 'Admin Puskesmas', badge: 'badge-primary' };
    return { title: 'Pasien', badge: 'badge-secondary' };
}

function showDetailModalFromBtn(btn) {
    const u = JSON.parse(btn.dataset.user);
    const meta = roleLabelMap(u.role);

    document.getElementById('detailUserRole').textContent = meta.title;
    document.getElementById('detailUserName').textContent = u.name || '-';

    const badge = document.getElementById('detailUserRoleBadge');
    badge.textContent = meta.title;
    badge.className = 'badge ' + meta.badge;

    document.getElementById('detailUserEmail').textContent = u.email || '-';
    document.getElementById('detailUserPhone').textContent = u.nomor_hp || '-';
    document.getElementById('detailUserPuskesmas').textContent = u.puskesmas_name || '-';
    document.getElementById('detailUserGender').textContent = u.jenis_kelamin || '-';
    document.getElementById('detailUserAge').textContent = u.usia ? (u.usia + ' tahun') : '-';
    document.getElementById('detailUserCreated').textContent = u.created_at || '-';

    const kodeRow = document.getElementById('detailKodeRow');
    const rctRow = document.getElementById('detailRctRow');
    if (u.role === 'pasien') {
        document.getElementById('detailUserKode').textContent = u.kode_peserta || '-';
        document.getElementById('detailUserRct').textContent = (u.kelompok_rct || 'umum').toUpperCase();
        kodeRow.classList.remove('d-none');
        rctRow.classList.remove('d-none');
    } else {
        kodeRow.classList.add('d-none');
        rctRow.classList.add('d-none');
    }

    $('#modalDetailUser').modal('show');
}

function showEditModalFromBtn(btn) {
    const u = JSON.parse(btn.dataset.user);
    const meta = roleLabelMap(u.role);

    document.getElementById('editUserRoleTitle').textContent = meta.title;
    document.getElementById('editUserName').value = u.name || '';
    document.getElementById('editUserEmail').value = u.email || '';
    document.getElementById('editUserPhone').value = u.nomor_hp || '';
    document.getElementById('editUserGender').value = u.jenis_kelamin || '';
    document.getElementById('editUserAge').value = u.usia || '';
    document.getElementById('editPasswordInput').value = '';

    const roleSelectGroup = document.getElementById('editRoleSelectGroup');
    const roleSelect = document.getElementById('editUserRoleSelect');
    const roleHidden = document.getElementById('editUserRoleHidden');

    if (u.role === 'pasien') {
        roleSelectGroup.classList.add('d-none');
        roleSelect.disabled = true;
        roleHidden.disabled = false;
        roleHidden.value = 'pasien';
        document.getElementById('editUserGender').required = true;
        document.getElementById('editUserAge').required = true;
    } else {
        roleSelectGroup.classList.remove('d-none');
        roleSelect.disabled = false;
        roleSelect.value = u.role;
        roleHidden.disabled = true;
        document.getElementById('editUserGender').required = false;
        document.getElementById('editUserAge').required = false;
    }

    document.getElementById('editUserPuskesmas').value = u.puskesmas || '';
    togglePuskesmasByRole(u.role, 'editPuskesmasGroup', 'editUserPuskesmas');

    document.getElementById('editUserForm').action = '/superadmin/users/' + u.id;
    $('#modalEditUser').modal('show');
}

function showDeleteUserModal(btn) {
    const u = JSON.parse(btn.dataset.user);
    const meta = roleLabelMap(u.role);

    document.getElementById('deleteUserForm').action = '/superadmin/users/' + u.id;
    document.getElementById('delUserName').textContent = u.name || '-';
    document.getElementById('delUserRoleText').textContent = meta.title;

    const warnBox = document.getElementById('delUserClinicalWarn');
    if (u.role === 'pasien' && (u.clinical_count || 0) > 0) {
        document.getElementById('delUserClinicalCount').textContent = u.clinical_count;
        warnBox.classList.remove('d-none');
    } else {
        warnBox.classList.add('d-none');
    }

    $('#modalDeleteUser').modal('show');
}
</script>
