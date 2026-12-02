{{-- Reusable Variant Image Lightbox Modal & Matrix Upload Helper --}}
<style>
    .vt-img-cell {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        min-height: 36px;
    }
    .vt-thumb-wrap {
        position: relative;
        width: 36px;
        height: 36px;
        border-radius: 6px;
        overflow: hidden;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        cursor: pointer;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .vt-thumb-wrap:hover {
        transform: scale(1.06);
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.18);
        border-color: #2563eb;
    }
    .vt-thumb-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .vt-thumb-empty {
        color: #94a3b8;
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
    }
    .vt-img-actions {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }
    .vt-img-btn {
        width: 22px;
        height: 18px;
        padding: 0;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        border-radius: 4px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        cursor: pointer;
        transition: all 0.12s ease;
        margin: 0;
    }
    .vt-img-btn:hover {
        background: #eff6ff;
        border-color: #3b82f6;
        color: #1d4ed8;
    }
    .vt-img-btn.vt-img-remove:hover {
        background: #fef2f2;
        border-color: #ef4444;
        color: #dc2626;
    }

    /* Full-Screen Image Lightbox Modal */
    #variantImageLightbox {
        position: fixed;
        inset: 0;
        z-index: 10999;
        background: rgba(15, 23, 42, 0.86);
        backdrop-filter: blur(4px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        animation: vtLightboxFadeIn 0.18s ease-out;
    }
    #variantImageLightbox.is-open {
        display: flex;
    }
    @keyframes vtLightboxFadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    .vt-lightbox-dialog {
        position: relative;
        max-width: 92vw;
        max-height: 92vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        background: #ffffff;
        border-radius: 12px;
        padding: 12px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    }
    .vt-lightbox-header {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 2px 4px 10px 4px;
        border-bottom: 1px solid #e2e8f0;
        margin-bottom: 10px;
    }
    .vt-lightbox-title {
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 70vw;
    }
    .vt-lightbox-subtitle {
        font-size: 11px;
        color: #64748b;
        margin-top: 2px;
    }
    .vt-lightbox-close {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #334155;
        font-size: 18px;
        line-height: 1;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: all 0.15s ease;
    }
    .vt-lightbox-close:hover {
        background: #ef4444;
        border-color: #ef4444;
        color: #ffffff;
    }
    .vt-lightbox-img {
        max-width: 86vw;
        max-height: 76vh;
        object-fit: contain;
        border-radius: 8px;
        background: #f1f5f9;
        display: block;
    }
    .vt-lightbox-hint {
        margin-top: 8px;
        font-size: 11px;
        color: #64748b;
    }
</style>

<div id="variantImageLightbox" role="dialog" aria-modal="true" aria-labelledby="vtLightboxTitle" onclick="if (event.target === this) window.closeVariantImageModal();">
    <div class="vt-lightbox-dialog" onclick="event.stopPropagation();">
        <div class="vt-lightbox-header">
            <div style="min-width: 0;">
                <h6 class="vt-lightbox-title" id="vtLightboxTitle">Variant Image</h6>
                <div class="vt-lightbox-subtitle" id="vtLightboxSubtitle"></div>
            </div>
            <button type="button" class="vt-lightbox-close" onclick="window.closeVariantImageModal()" title="Close (ESC)" aria-label="Close">&times;</button>
        </div>
        <img id="vtLightboxImg" class="vt-lightbox-img" src="" alt="Variant Preview">
        <div class="vt-lightbox-hint">Press <kbd>ESC</kbd> or click outside to close</div>
    </div>
</div>

<script>
(function () {
    const UPLOAD_BASE_URL = @json(asset('uploads/products'));
    const UPLOAD_ENDPOINT = @json(route('products.variant_image.upload'));

    window.resolveVariantImageUrl = function (imgPath) {
        if (!imgPath) return '';
        if (/^https?:\/\//i.test(imgPath)) return imgPath;
        return UPLOAD_BASE_URL.replace(/\/$/, '') + '/' + String(imgPath).replace(/^\/+/, '');
    };

    window.openVariantImageModal = function (url, title, subtitle) {
        if (!url) return;
        const modal = document.getElementById('variantImageLightbox');
        const img = document.getElementById('vtLightboxImg');
        const titleEl = document.getElementById('vtLightboxTitle');
        const subEl = document.getElementById('vtLightboxSubtitle');
        if (!modal || !img) return;

        img.src = url;
        if (titleEl) titleEl.textContent = title || 'Variant Image';
        if (subEl) {
            subEl.textContent = subtitle || '';
            subEl.style.display = subtitle ? 'block' : 'none';
        }
        modal.classList.add('is-open');
        document.body.style.overflow = 'hidden';
    };

    window.closeVariantImageModal = function () {
        const modal = document.getElementById('variantImageLightbox');
        const img = document.getElementById('vtLightboxImg');
        if (!modal) return;
        modal.classList.remove('is-open');
        if (img) img.src = '';
        document.body.style.overflow = '';
    };

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            const modal = document.getElementById('variantImageLightbox');
            if (modal && modal.classList.contains('is-open')) {
                window.closeVariantImageModal();
            }
        }
    });

    function escapeAttr(str) {
        return String(str || '').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    window.renderVariantImageCellHtml = function (imagePath, variantLabel) {
        const cleanPath = String(imagePath || '').trim();
        const url = cleanPath ? window.resolveVariantImageUrl(cleanPath) : '';
        const safeLabel = escapeAttr(variantLabel || 'Variant Image');

        return `
            <div class="vt-img-cell" data-variant-label="${safeLabel}">
                <input type="hidden" name="variant_image[]" class="variant-image-hidden" value="${escapeAttr(cleanPath)}">
                <div class="vt-thumb-wrap" onclick="window.onVariantThumbClick(this)" title="${url ? 'Click to view large image' : 'Click upload button to add image'}">
                    ${url
                        ? `<img src="${escapeAttr(url)}" alt="${safeLabel}">`
                        : `<span class="vt-thumb-empty"><i class="fas fa-image"></i></span>`
                    }
                </div>
                <div class="vt-img-actions">
                    <label class="vt-img-btn" title="${url ? 'Change Image' : 'Upload Image'}">
                        <i class="fas fa-camera"></i>
                        <input type="file" accept="image/*" class="d-none vt-img-file-input" onchange="window.handleVariantRowImageSelect(this)">
                    </label>
                    <button type="button" class="vt-img-btn vt-img-remove ${url ? '' : 'd-none'}" onclick="window.clearVariantRowImage(this)" title="Remove Image">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `;
    };

    window.onVariantThumbClick = function (thumbWrap) {
        const img = thumbWrap.querySelector('img');
        if (!img || !img.src) {
            const fileInp = thumbWrap.closest('.vt-img-cell')?.querySelector('.vt-img-file-input');
            if (fileInp) fileInp.click();
            return;
        }
        const cell = thumbWrap.closest('.vt-img-cell');
        const tr = thumbWrap.closest('tr');
        const vName = tr?.querySelector('[name="variant_name[]"]')?.value || cell?.dataset.variantLabel || 'Variant Image';
        const vSerial = tr?.querySelector('[name="variant_serial_no[]"]')?.value || '';
        const vItem = tr?.querySelector('[name="variant_item_number[]"]')?.value || '';
        const sub = [vItem, vSerial].filter(Boolean).join(' • ');
        window.openVariantImageModal(img.src, vName, sub);
    };

    window.clearVariantRowImage = function (btn) {
        const cell = btn.closest('.vt-img-cell');
        if (!cell) return;
        const hidden = cell.querySelector('.variant-image-hidden');
        const thumbWrap = cell.querySelector('.vt-thumb-wrap');
        if (hidden) hidden.value = '';
        if (thumbWrap) {
            thumbWrap.innerHTML = '<span class="vt-thumb-empty"><i class="fas fa-image"></i></span>';
            thumbWrap.title = 'Click upload button to add image';
        }
        btn.classList.add('d-none');
    };

    window.handleVariantRowImageSelect = async function (inputEl) {
        const file = inputEl.files && inputEl.files[0];
        if (!file) return;
        const cell = inputEl.closest('.vt-img-cell');
        if (!cell) return;

        const thumbWrap = cell.querySelector('.vt-thumb-wrap');
        const hidden = cell.querySelector('.variant-image-hidden');
        const removeBtn = cell.querySelector('.vt-img-remove');

        if (thumbWrap) {
            thumbWrap.innerHTML = '<span class="vt-thumb-empty"><i class="fas fa-spinner fa-spin text-primary"></i></span>';
        }

        const formData = new FormData();
        formData.append('image', file);
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
            || document.querySelector('input[name="_token"]')?.value || '';

        try {
            const resp = await fetch(UPLOAD_ENDPOINT, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: formData
            });
            const data = await resp.json();
            if (!resp.ok || !data.status) {
                throw new Error(data.message || 'Upload failed');
            }
            if (hidden) hidden.value = data.path;
            if (thumbWrap) {
                thumbWrap.innerHTML = `<img src="${escapeAttr(data.url)}" alt="Variant">`;
                thumbWrap.title = 'Click to view large image';
            }
            if (removeBtn) removeBtn.classList.remove('d-none');
        } catch (err) {
            alert('Image upload failed: ' + (err.message || 'Unknown error'));
            const prevPath = hidden ? hidden.value : '';
            if (thumbWrap) {
                thumbWrap.innerHTML = prevPath
                    ? `<img src="${escapeAttr(window.resolveVariantImageUrl(prevPath))}" alt="Variant">`
                    : '<span class="vt-thumb-empty"><i class="fas fa-image"></i></span>';
            }
        } finally {
            inputEl.value = '';
        }
    };
})();
</script>
