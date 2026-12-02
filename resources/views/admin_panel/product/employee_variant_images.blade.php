@extends('admin_panel.layout.app')

@section('content')
<style>
    .evp-wrapper {
        background: #f1f5f9;
        min-height: calc(100vh - 110px);
        padding: 18px;
        font-size: 14px;
    }
    .evp-wrapper .badge {
        line-height: 1.35 !important;
        padding: 4px 9px !important;
        font-size: 12.5px !important;
        font-weight: 600 !important;
        border-radius: 6px !important;
        display: inline-flex;
        align-items: center;
    }
    .evp-header-card {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
        color: #ffffff;
        border-radius: 12px;
        padding: 18px 22px;
        margin-bottom: 16px;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.14);
    }
    .evp-kpi-pill {
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.25);
        border-radius: 8px;
        padding: 7px 14px;
        font-size: 13.5px;
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }
    .evp-toolbar {
        background: #ffffff;
        border: 1px solid #dbe2ea;
        border-radius: 10px;
        padding: 14px 16px;
        margin-bottom: 16px;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
    }
    .evp-toolbar .form-control,
    .evp-toolbar .btn {
        font-size: 14px;
        height: 38px;
    }
    .evp-filter-btn {
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        font-size: 13.5px;
        font-weight: 600;
        padding: 7px 14px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .evp-filter-btn:hover {
        background: #f8fafc;
        border-color: #94a3b8;
    }
    .evp-filter-btn.active {
        background: #1d4ed8;
        border-color: #1d4ed8;
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(29, 78, 216, 0.25);
    }
    .evp-product-card {
        background: #ffffff;
        border: 1px solid #dbe2ea;
        border-radius: 12px;
        margin-bottom: 16px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
    }
    .evp-product-head {
        background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 1px solid #dbe2ea;
        padding: 12px 16px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }
    .evp-table th {
        font-size: 12.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #334155;
        background: #f8fafc;
        border-bottom: 1px solid #dbe2ea;
        padding: 10px 12px;
        white-space: nowrap;
    }
    .evp-table td {
        padding: 10px 12px;
        vertical-align: middle;
        font-size: 14px;
        color: #0f172a;
        border-bottom: 1px solid #f1f5f9;
    }
    .evp-table tbody tr:hover td {
        background: #f8fafc;
    }
    .evp-thumb {
        width: 50px;
        height: 50px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        overflow: hidden;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: transform 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .evp-thumb:hover {
        transform: scale(1.07);
        border-color: #2563eb;
        box-shadow: 0 3px 10px rgba(37, 99, 235, 0.18);
    }
    .evp-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .evp-upload-label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
        border-radius: 7px;
        padding: 6px 12px;
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
        margin: 0;
        transition: all 0.15s ease;
    }
    .evp-upload-label:hover {
        background: #1d4ed8;
        color: #ffffff;
        border-color: #1d4ed8;
    }
</style>

<div class="evp-wrapper">
    {{-- Header --}}
    <div class="evp-header-card d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h4 class="mb-1 fw-bold text-white d-flex align-items-center gap-2">
                <i class="fas fa-images"></i>
                <span>Variant Image Portal</span>
            </h4>
            <div style="font-size: 13.5px; color: #cbd5e1;">
                Employee &amp; Warehouse Staff Portal &bull; Upload, capture, or inspect product variant images
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <div class="evp-kpi-pill">
                <i class="fas fa-boxes-stacked"></i>
                <span>Products: <strong id="evpTotalProducts">0</strong></span>
            </div>
            <div class="evp-kpi-pill">
                <i class="fas fa-layer-group"></i>
                <span>Variants: <strong id="evpTotalVariants">0</strong></span>
            </div>
            <div class="evp-kpi-pill">
                <i class="fas fa-exclamation-triangle text-warning"></i>
                <span>Missing Images: <strong id="evpMissingImages">0</strong></span>
            </div>
        </div>
    </div>

    {{-- Search & Filter Toolbar --}}
    <div class="evp-toolbar">
        <div class="row g-2 align-items-center">
            <div class="col-12 col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" id="evpSearchInput" class="form-control border-start-0"
                           placeholder="Search by Product Name, Item #, Serial No, SKU, or Scan Barcode..."
                           autocomplete="off">
                    <button type="button" class="btn btn-primary fw-semibold" id="evpSearchBtn">Search</button>
                </div>
            </div>
            <div class="col-12 col-md-6 d-flex flex-wrap align-items-center justify-content-md-end gap-2">
                <button type="button" class="evp-filter-btn active" data-filter="all">All Variants</button>
                <button type="button" class="evp-filter-btn" data-filter="missing">Missing Image Only</button>
                <button type="button" class="evp-filter-btn" data-filter="has_image">Has Image</button>
            </div>
        </div>
    </div>

    {{-- Results Container --}}
    <div id="evpResultsContainer">
        <div class="text-center py-5 text-muted">
            <i class="fas fa-spinner fa-spin fa-2x mb-2 text-primary"></i>
            <div>Loading product variants...</div>
        </div>
    </div>

    {{-- Pagination --}}
    <div id="evpPagination" class="d-flex justify-content-between align-items-center mt-3"></div>
</div>

@include('admin_panel.partials.variant_image_lightbox')

<script>
(function () {
    const SEARCH_URL = @json(route('employee.variant_images.search'));
    const UPDATE_URL = @json(route('employee.variant_images.update'));
    const REMOVE_URL = @json(route('employee.variant_images.remove'));
    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || @json(csrf_token());

    let currentFilter = 'all';
    let currentPage = 1;
    let searchTimer = null;

    function esc(str) {
        return String(str ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    async function loadVariants(page = 1) {
        currentPage = page;
        const q = document.getElementById('evpSearchInput').value.trim();
        const container = document.getElementById('evpResultsContainer');
        container.innerHTML = '<div class="text-center py-5 text-muted"><i class="fas fa-spinner fa-spin fa-2x mb-2 text-primary"></i><div>Loading variants...</div></div>';

        try {
            const url = new URL(SEARCH_URL, window.location.origin);
            url.searchParams.set('q', q);
            url.searchParams.set('filter', currentFilter);
            url.searchParams.set('page', page);

            const resp = await fetch(url.toString(), { headers: { 'Accept': 'application/json' } });
            const data = await resp.json();

            document.getElementById('evpTotalProducts').textContent = data.total_products ?? 0;
            document.getElementById('evpTotalVariants').textContent = data.total_variants ?? 0;
            document.getElementById('evpMissingImages').textContent = data.missing_images ?? 0;

            renderProducts(data.products || []);
            renderPagination(data.page || 1, data.last_page || 1, data.total_products || 0);
        } catch (err) {
            container.innerHTML = '<div class="alert alert-danger">Failed to load variants. Please refresh and try again.</div>';
        }
    }

    function renderProducts(products) {
        const container = document.getElementById('evpResultsContainer');
        if (!products.length) {
            container.innerHTML = `
                <div class="evp-product-card p-5 text-center text-muted">
                    <i class="fas fa-box-open fa-2x mb-2 opacity-50"></i>
                    <div class="fw-semibold">No matching product variants found.</div>
                    <div style="font-size: 12px;">Try clearing your search or switching the filter.</div>
                </div>`;
            return;
        }

        container.innerHTML = products.map(prod => `
            <div class="evp-product-card">
                <div class="evp-product-head">
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <span class="fw-bold text-dark" style="font-size: 15.5px;">${esc(prod.item_name)}</span>
                        <span class="badge bg-white text-secondary border font-monospace">${esc(prod.item_code || prod.item_number || 'ID #' + prod.id)}</span>
                    </div>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">${prod.variants.length} Variant(s)</span>
                </div>
                <div class="table-responsive">
                    <table class="table evp-table mb-0">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 72px;">Image</th>
                                <th>Serial / Item #</th>
                                <th>Variant &amp; Attributes</th>
                                <th>Barcode</th>
                                <th class="text-center">Stock</th>
                                <th>Location</th>
                                <th>Last Updated</th>
                                <th class="text-end" style="width: 190px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${prod.variants.map(v => renderVariantRow(prod.id, v)).join('')}
                        </tbody>
                    </table>
                </div>
            </div>
        `).join('');
    }

    function renderVariantRow(productId, v) {
        const hasImg = !!v.image_url;
        const rowId = `evp-row-${productId}-${v.index}`;
        const attrBadges = [v.color, v.size]
            .filter(x => x && x !== '-')
            .map(x => `<span class="badge bg-light text-dark border me-1">${esc(x)}</span>`)
            .join('');

        return `
            <tr id="${rowId}">
                <td class="text-center">
                    <div class="evp-thumb" onclick="window.evpPreviewVariant(${productId}, ${v.index}, '${esc(v.image_url || '')}', '${esc(v.name)}', '${esc(v.serial_no)}')"
                         title="${hasImg ? 'Click to view large image' : 'No image yet'}">
                        ${hasImg
                            ? `<img src="${esc(v.image_url)}" alt="${esc(v.name)}">`
                            : `<i class="fas fa-image text-muted"></i>`
                        }
                    </div>
                </td>
                <td>
                    <div class="fw-bold text-primary font-monospace" style="font-size: 14px;">${esc(v.serial_no)}</div>
                    <div class="text-muted font-monospace" style="font-size: 13px;">${esc(v.item_number)}</div>
                </td>
                <td>
                    <div class="fw-semibold text-dark" style="font-size: 14px;">${esc(v.name)}</div>
                    <div class="mt-1 d-flex flex-wrap gap-1">${attrBadges || '<span class="text-muted" style="font-size:13px;">Standard</span>'}</div>
                </td>
                <td class="font-monospace text-dark" style="font-size: 14px;">${esc(v.barcode || '-')}</td>
                <td class="text-center fw-bold" style="font-size: 14px;">${esc(v.stock)}</td>
                <td style="font-size: 14px;">
                    ${(v.location && v.location !== '-')
                        ? `<span class="badge bg-info-subtle text-info-emphasis border border-info-subtle"><i class="fas fa-map-marker-alt me-1"></i>${esc(v.location)}</span>`
                        : '<span class="text-muted">—</span>'
                    }
                </td>
                <td style="font-size: 13px;" class="text-muted evp-audit-cell">
                    ${v.image_updated_by
                        ? `<div><i class="fas fa-user-check text-success me-1"></i>${esc(v.image_updated_by)}</div><div>${esc(v.image_updated_at || '')}</div>`
                        : '<span>—</span>'
                    }
                </td>
                <td class="text-end">
                    <div class="d-inline-flex align-items-center gap-1">
                        <label class="evp-upload-label">
                            <i class="fas fa-camera"></i>
                            <span>${hasImg ? 'Change' : 'Add Photo'}</span>
                            <input type="file" accept="image/*" capture="environment" class="d-none"
                                   onchange="window.evpUploadVariantImage(${productId}, ${v.index}, this)">
                        </label>
                        ${hasImg ? `
                            <button type="button" class="btn btn-sm btn-outline-danger" style="padding: 6px 10px;"
                                    onclick="window.evpRemoveVariantImage(${productId}, ${v.index})" title="Remove Image">
                                <i class="fas fa-trash-alt" style="font-size: 13px;"></i>
                            </button>
                        ` : ''}
                    </div>
                </td>
            </tr>
        `;
    }

    window.evpPreviewVariant = function (productId, vIdx, url, title, serial) {
        const row = document.getElementById(`evp-row-${productId}-${vIdx}`);
        const liveImg = row ? row.querySelector('.evp-thumb img') : null;
        const finalUrl = liveImg ? liveImg.src : url;
        if (finalUrl) {
            window.openVariantImageModal(finalUrl, title, serial ? 'Serial: ' + serial : '');
        }
    };

    window.evpUploadVariantImage = async function (productId, variantIndex, inputEl) {
        const file = inputEl.files && inputEl.files[0];
        if (!file) return;

        const row = document.getElementById(`evp-row-${productId}-${variantIndex}`);
        const thumb = row?.querySelector('.evp-thumb');
        if (thumb) thumb.innerHTML = '<i class="fas fa-spinner fa-spin text-primary"></i>';

        const fd = new FormData();
        fd.append('product_id', productId);
        fd.append('variant_index', variantIndex);
        fd.append('image', file);

        try {
            const resp = await fetch(UPDATE_URL, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' },
                body: fd
            });
            const data = await resp.json();
            if (!resp.ok || !data.status) {
                throw new Error(data.message || 'Upload failed');
            }
            loadVariants(currentPage);
        } catch (err) {
            alert('Error: ' + (err.message || 'Could not upload image'));
            loadVariants(currentPage);
        } finally {
            inputEl.value = '';
        }
    };

    window.evpRemoveVariantImage = async function (productId, variantIndex) {
        if (!confirm('Remove this variant image?')) return;
        try {
            const resp = await fetch(REMOVE_URL, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ product_id: productId, variant_index: variantIndex })
            });
            const data = await resp.json();
            if (!resp.ok || !data.status) {
                throw new Error(data.message || 'Failed to remove image');
            }
            loadVariants(currentPage);
        } catch (err) {
            alert('Error: ' + (err.message || 'Could not remove image'));
        }
    };

    function renderPagination(page, lastPage, total) {
        const el = document.getElementById('evpPagination');
        if (lastPage <= 1) {
            el.innerHTML = `<div class="text-muted" style="font-size:12px;">Showing ${total} product(s)</div>`;
            return;
        }
        el.innerHTML = `
            <div class="text-muted" style="font-size:12px;">Page ${page} of ${lastPage} (${total} products)</div>
            <div class="btn-group btn-group-sm">
                <button type="button" class="btn btn-outline-secondary" ${page <= 1 ? 'disabled' : ''} onclick="window.evpGoPage(${page - 1})">Prev</button>
                <button type="button" class="btn btn-outline-secondary" ${page >= lastPage ? 'disabled' : ''} onclick="window.evpGoPage(${page + 1})">Next</button>
            </div>
        `;
    }

    window.evpGoPage = function (p) {
        loadVariants(p);
    };

    document.querySelectorAll('.evp-filter-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.evp-filter-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentFilter = this.dataset.filter;
            loadVariants(1);
        });
    });

    document.getElementById('evpSearchBtn').addEventListener('click', () => loadVariants(1));
    document.getElementById('evpSearchInput').addEventListener('input', () => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => loadVariants(1), 350);
    });
    document.getElementById('evpSearchInput').addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            clearTimeout(searchTimer);
            loadVariants(1);
        }
    });

    loadVariants(1);
})();
</script>
@endsection
