{{-- Komponen Pencarian Publik (Bootstrap 5 / Medicio) --}}
<div class="container mt-4 mb-2">
    <form method="GET" action="{{ $action }}" class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="input-group">
                <input type="search" name="search" class="form-control"
                       placeholder="{{ $placeholder ?? 'Cari...' }}"
                       value="{{ request('search') }}"
                       style="min-height: 44px; border-color: #CBD5E1;">
                <button type="submit" class="btn btn-primary px-3" style="background-color: var(--kf-primary); border-color: var(--kf-primary);" aria-label="Cari">
                    <i class="bi bi-search"></i>
                </button>
                @if (request()->filled('search'))
                    <a href="{{ $action }}" class="btn btn-outline-secondary px-3 d-inline-flex align-items-center" aria-label="Reset Pencarian">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </div>
    </form>
</div>
