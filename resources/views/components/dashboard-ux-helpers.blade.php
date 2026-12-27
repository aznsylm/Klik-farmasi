{{-- Global Dashboard UX Helpers: .btn-aksi, scrollable modal, Toast, 1-Click Copy, Anti Double-Submit, Live Search --}}
<style>
    .aksi-group {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        flex-wrap: nowrap;
    }
    .aksi-group form {
        display: inline-flex;
        margin: 0;
    }
    .btn-aksi {
        width: 28px;
        height: 28px;
        padding: 0 !important;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        font-size: 0.78rem;
        line-height: 1;
        border-radius: 4px !important;
        vertical-align: middle;
    }
    .modal-body {
        max-height: 68vh;
        overflow-y: auto;
    }
    .card-header.d-flex::after,
    .card-footer.d-flex::after {
        display: none !important;
        content: none !important;
    }
    #kf-toast-stack {
        position: fixed;
        top: 16px;
        right: 16px;
        z-index: 1085;
        display: flex;
        flex-direction: column;
        gap: 8px;
        max-width: 340px;
        width: calc(100vw - 32px);
        pointer-events: none;
    }
    .kf-toast-item {
        pointer-events: auto;
        background: #ffffff;
        color: #0F172A;
        border: 1px solid #E2E8F0;
        border-left: 4px solid var(--kf-primary);
        border-radius: 6px;
        padding: 10px 14px;
        font-size: 0.875rem;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.12);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .kf-toast-item.kf-toast-error { border-left-color: #DC2626; }
    .kf-toast-item.kf-toast-warning { border-left-color: var(--kf-accent); }
    .kf-toast-item.kf-toast-info { border-left-color: #0284C7; }
    .kf-loading-fade {
        opacity: 0.55;
        pointer-events: none;
        transition: opacity 0.15s ease;
    }
    /* Solid pulse skeleton (tanpa gradient) */
    .kf-skeleton {
        background-color: #E2E8F0;
        animation: kf-pulse 1.3s ease-in-out infinite;
    }
    .kf-img-skeleton {
        background-color: #E2E8F0;
    }
    @keyframes kf-pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }
    /* Top navigation progress bar */
    #kf-top-progress {
        position: fixed;
        top: 0;
        left: 0;
        height: 3px;
        width: 0;
        background-color: var(--kf-accent);
        z-index: 9999;
        opacity: 0;
        pointer-events: none;
        transition: width 0.35s ease, opacity 0.2s ease;
    }
</style>

<div id="kf-top-progress" aria-hidden="true"></div>
<div id="kf-toast-stack" aria-live="polite" aria-atomic="true"></div>

<script>
    window.kfToast = function(arg1, arg2) {
        const validTypes = ['success', 'error', 'warning', 'info'];
        let type = 'success';
        let message = '';
        if (validTypes.includes(arg1) && typeof arg2 === 'string') {
            type = arg1;
            message = arg2;
        } else {
            message = arg1;
            type = validTypes.includes(arg2) ? arg2 : 'success';
        }
        const stack = document.getElementById('kf-toast-stack');
        if (!stack || !message) return;
        const item = document.createElement('div');
        item.className = 'kf-toast-item kf-toast-' + type;
        const text = document.createElement('span');
        text.textContent = message;
        const closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'close ml-2';
        closeBtn.style.fontSize = '1rem';
        closeBtn.innerHTML = '&times;';
        closeBtn.onclick = () => item.remove();
        item.appendChild(text);
        item.appendChild(closeBtn);
        stack.appendChild(item);
        setTimeout(() => { if (item.parentNode) item.remove(); }, 4000);
    };

    window.kfCopy = function(text, triggerBtn) {
        if (!text) return;
        const done = () => {
            window.kfToast('success', 'Berhasil disalin ke clipboard.');
            if (triggerBtn) {
                const orig = triggerBtn.innerHTML;
                triggerBtn.innerHTML = '<i class="fas fa-check"></i>';
                setTimeout(() => { triggerBtn.innerHTML = orig; }, 1600);
            }
        };
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(done).catch(() => {
                window.prompt('Salin teks berikut:', text);
            });
        } else {
            const ta = document.createElement('textarea');
            ta.value = text;
            ta.style.position = 'fixed';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.select();
            try { document.execCommand('copy'); done(); } catch (e) { window.prompt('Salin teks berikut:', text); }
            ta.remove();
        }
    };

    window.kfFilterNumeric = function(input) {
        if (!input) return;
        input.value = input.value.replace(/[^0-9+]/g, '');
    };

    // Reusable debounced Live Search + Auto-Filter (tanpa reload & tanpa hilang fokus)
    window.kfBindLiveSearch = function(formSelector, targetSelector) {
        const form = document.querySelector(formSelector);
        const target = document.querySelector(targetSelector);
        if (!form || !target) return;

        let timer = null;
        let controller = null;

        const runFetch = (url) => {
            if (controller) controller.abort();
            controller = new AbortController();
            target.classList.add('kf-loading-fade');

            fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' },
                signal: controller.signal
            })
            .then(res => res.text())
            .then(html => {
                const doc = new DOMParser().parseFromString(html, 'text/html');
                const fresh = doc.querySelector(targetSelector);
                if (fresh) {
                    target.innerHTML = fresh.innerHTML;
                    window.history.replaceState({}, '', url);
                }
            })
            .catch(err => {
                if (err.name !== 'AbortError') console.error(err);
            })
            .finally(() => {
                target.classList.remove('kf-loading-fade');
            });
        };

        const buildUrl = () => {
            const params = new URLSearchParams(new FormData(form));
            for (const [k, v] of [...params.entries()]) {
                if (!String(v).trim()) params.delete(k);
            }
            const qs = params.toString();
            const base = form.getAttribute('action') || window.location.pathname;
            return qs ? base + '?' + qs : base;
        };

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            clearTimeout(timer);
            runFetch(buildUrl());
        });

        form.querySelectorAll('input[type="text"], input[type="search"]').forEach(inp => {
            inp.addEventListener('input', function() {
                clearTimeout(timer);
                timer = setTimeout(() => runFetch(buildUrl()), 300);
            });
        });

        form.querySelectorAll('select').forEach(sel => {
            sel.addEventListener('change', function() {
                clearTimeout(timer);
                runFetch(buildUrl());
            });
        });

        target.addEventListener('click', function(e) {
            const link = e.target.closest('.pagination a');
            if (link && link.href) {
                e.preventDefault();
                runFetch(link.href);
            }
        });
    };

    // Global Anti Double-Submit untuk form POST/PUT/PATCH/DELETE biasa (abaikan form AJAX yang memanggil preventDefault)
    document.addEventListener('submit', function(e) {
        if (e.defaultPrevented) return;
        const form = e.target;
        if (!form || form.tagName !== 'FORM') return;
        const method = (form.getAttribute('method') || 'GET').toUpperCase();
        if (method === 'GET' || form.dataset.noLock === 'true') return;
        if (form.dataset.submitting === 'true') {
            e.preventDefault();
            return;
        }
        form.dataset.submitting = 'true';
        const btn = form.querySelector('button[type="submit"]');
        if (btn && !btn.disabled) {
            btn.disabled = true;
            if (btn.textContent.trim().length > 0 && !btn.classList.contains('btn-aksi')) {
                btn.dataset.origHtml = btn.innerHTML;
                btn.textContent = 'Memproses...';
            }
        }
    });

    // Tampilkan flash session sebagai toast otomatis + top progress bar
    document.addEventListener('DOMContentLoaded', function() {
        @if (session('success'))
            window.kfToast('success', @json(session('success')));
        @endif
        @if (session('error'))
            window.kfToast('error', @json(session('error')));
        @endif
        @if (session('info'))
            window.kfToast('info', @json(session('info')));
        @endif

        const bar = document.getElementById('kf-top-progress');
        if (bar) {
            document.addEventListener('click', function(e) {
                const a = e.target.closest('a[href]');
                if (!a || e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey) return;
                const href = a.getAttribute('href') || '';
                if (!href || href.startsWith('#') || href.startsWith('javascript:') || href.startsWith('mailto:') || href.startsWith('tel:') || a.target === '_blank' || a.hasAttribute('download') || a.dataset.toggle) return;
                bar.style.opacity = '1';
                bar.style.width = '72%';
            });
            window.addEventListener('pageshow', function() {
                bar.style.width = '0';
                bar.style.opacity = '0';
            });
        }
    });
</script>


<!-- Global Modal Konfirmasi Hapus -->
<div class="modal fade" id="kfGlobalDeleteModal" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <form method="POST" id="kfGlobalDeleteForm" class="modal-content">
            @csrf
            @method('DELETE')
            <div class="modal-header bg-danger">
                <h5 class="modal-title text-white">Konfirmasi Hapus</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body small">
                <p class="mb-2">Anda yakin ingin menghapus <strong id="kfGlobalDeleteLabel"></strong>?</p>
                <div id="kfGlobalDeleteNote" class="alert alert-warning py-2 mb-0 d-none"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
            </div>
        </form>
    </div>
</div>

<script>
    window.kfConfirmDelete = function(actionUrl, label, note) {
        document.getElementById('kfGlobalDeleteForm').action = actionUrl;
        document.getElementById('kfGlobalDeleteLabel').textContent = label || 'data ini';
        const noteEl = document.getElementById('kfGlobalDeleteNote');
        if (note) {
            noteEl.textContent = note;
            noteEl.classList.remove('d-none');
        } else {
            noteEl.classList.add('d-none');
        }
        $('#kfGlobalDeleteModal').modal('show');
    };
    window.kfConfirmDeleteBtn = function(btn) {
        if (!btn) return;
        window.kfConfirmDelete(
            btn.dataset.deleteUrl || '',
            btn.dataset.deleteLabel || 'data ini',
            btn.dataset.deleteNote || ''
        );
    };
</script>
