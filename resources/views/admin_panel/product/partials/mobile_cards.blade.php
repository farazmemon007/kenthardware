@if ($products->isEmpty())
    <div class="prod-mcard text-center py-4">
        <div class="text-muted mb-2" style="font-size: 28px;"><i class="fas fa-box-open"></i></div>
        <div class="fw-bold text-dark" style="font-size: 14px;">No products found</div>
        <div class="text-muted small mt-1">Try adjusting your search or filter, or add a new item.</div>
    </div>
@endif
@foreach ($products as $key => $product)
    @php
        $stockPieces = (float) ($product->warehouse_stocks_sum_total_pieces ?? 0);
        $ppb = $product->pieces_per_box > 0 ? $product->pieces_per_box : 1;
        if (($product->size_mode === 'by_cartons' || $product->size_mode === 'by_size') && $ppb > 1) {
            $boxes = floor($stockPieces / $ppb);
            $loose = $stockPieces % $ppb;
            $stockDisplay = $loose > 0 ? "{$boxes}.{$loose}" : "{$boxes}";
            $stockUnit    = $loose > 0 ? 'Box.Loose' : 'Boxes';
        } else {
            $stockDisplay = $stockPieces;
            $stockUnit    = 'Pcs';
        }
        $stockClass = $stockPieces == 0 ? 'zero' : (($product->alert_carton_quantity && $stockPieces <= $product->alert_carton_quantity) ? 'low' : '');

        if ($product->size_mode === 'by_size') {
            $m2 = ($product->height * $product->width) / 10000;
            $tradePrice  = $m2 * (float)$product->purchase_price_per_m2;
            $retailPrice = $m2 * (float)$product->price_per_m2;
        } else {
            $tradePrice  = (float)$product->purchase_price_per_piece;
            $retailPrice = (float)$product->sale_price_per_piece ?: (float)$product->sale_price_per_box;
        }
    @endphp
    <div class="prod-mcard {{ $product->is_active ? '' : 'row-inactive' }}" id="pmcard-{{ $product->id }}" data-id="{{ $product->id }}">
        {{-- Header: Select + Thumb + Name + Status + Codes --}}
        <div class="prod-mcard-hd">
            <div class="prod-mcard-check-wrap">
                <input type="checkbox" class="selectProduct row-check" value="{{ $product->id }}">
            </div>
            @if ($product->image)
                <img src="{{ asset('uploads/products/' . $product->image) }}" alt="{{ $product->item_name }}" class="prod-mcard-thumb">
            @else
                <div class="prod-mcard-thumb-empty"><i class="fas fa-box-open"></i></div>
            @endif
            <div class="prod-mcard-title-wrap">
                <div class="prod-mcard-title-row">
                    <div class="prod-mcard-name">{{ $product->item_name }}</div>
                    @if($product->is_active)
                        <span class="status-active prod-mcard-status" id="mstatus-badge-{{ $product->id }}">Active</span>
                    @else
                        <span class="status-inactive prod-mcard-status" id="mstatus-badge-{{ $product->id }}">Inactive</span>
                    @endif
                </div>
                <div class="prod-mcard-codes">
                    <span class="prod-mcard-sr">#{{ $products->firstItem() + $key }}</span>
                    @if(!empty($product->item_number))
                        <span class="badge bg-primary text-white font-monospace prod-mcard-uniq">#{{ $product->item_number }}</span>
                    @endif
                    <span class="item-code prod-mcard-sku">{{ $product->item_code }}</span>
                </div>
            </div>
        </div>

        {{-- Category & Brand Chips --}}
        @if($product->category_relation || $product->brand)
            <div class="prod-mcard-tags">
                @if($product->category_relation)
                    <span class="meta-chip"><i class="fas fa-layer-group"></i> {{ $product->category_relation->name }}</span>
                @endif
                @if($product->brand)
                    <span class="meta-chip"><i class="fas fa-tag"></i> {{ $product->brand->name }}</span>
                @endif
            </div>
        @endif

        {{-- Key Metrics Grid --}}
        <div class="prod-mcard-stats">
            <div class="prod-mcard-stat-cell">
                <span class="prod-mcard-stat-lbl">Stock</span>
                <span class="stock-badge {{ $stockClass }} prod-mcard-stock">
                    <i class="fas fa-cubes"></i> {{ $stockDisplay }} <span class="stock-unit">{{ $stockUnit }}</span>
                </span>
            </div>
            <div class="prod-mcard-stat-cell">
                <span class="prod-mcard-stat-lbl">Sky / Rot Code</span>
                <div class="prod-mcard-pcodes">
                    <span class="prod-mcard-pcode-pill" title="Sky P-Code">{{ $product->p_code ?: \App\Services\PCodeService::encode($retailPrice) }}</span>
                    <span class="text-muted">/</span>
                    <span class="prod-mcard-pcode-pill" title="Rot P-Code">{{ $product->rot_p_code ?: \App\Services\PCodeService::encode((float)($product->wholesale_price ?? 0)) }}</span>
                </div>
            </div>
            @if ($canViewProductCost)
                <div class="prod-mcard-stat-cell">
                    <span class="prod-mcard-stat-lbl">Cost Price</span>
                    <span class="prod-mcard-cost-val">Rs. {{ number_format($tradePrice, 2) }}</span>
                </div>
            @endif
        </div>

        {{-- Action Buttons Dock --}}
        <div class="prod-mcard-actions">
            <input type="radio" class="form-check-input row-matrix-radio d-none" name="m_row_matrix_radio" id="mRowMatrixRadio_{{ $product->id }}" data-id="{{ $product->id }}">
            <div class="prod-mcard-act-row">
                <button type="button" class="btn-act btn-act-view viewProductBtn prod-mcard-btn" data-id="{{ $product->id }}">
                    <i class="fas fa-th-large"></i> <span>Matrix</span>
                </button>
                <button type="button" class="btn-act prod-mcard-btn prod-mcard-btn-details mobileOpenDetailsBtn" data-id="{{ $product->id }}">
                    <i class="fas fa-info-circle"></i> <span>Details</span>
                </button>
                @if (auth()->user()->can('products.edit') || auth()->user()->email === 'admin@admin.com')
                    <a href="{{ route('products.edit', $product->id) }}" class="btn-act btn-act-edit prod-mcard-btn">
                        <i class="fas fa-pencil-alt"></i> <span>Edit</span>
                    </a>
                @endif
            </div>
            <div class="prod-mcard-act-row">
                <button type="button" class="btn-act btn-act-barcode openLabelPrintModalBtn prod-mcard-btn prod-mcard-btn-wide" data-id="{{ $product->id }}" title="Print 38x26mm Labels">
                    <i class="fas fa-barcode"></i> <span>Print Label</span>
                </button>
                @if (auth()->user()->can('products.edit') || auth()->user()->email === 'admin@admin.com')
                    <button type="button"
                        class="btn-act {{ $product->is_active ? 'btn-act-deact' : 'btn-act-act' }} toggle-active-btn prod-mcard-btn prod-mcard-btn-state"
                        data-id="{{ $product->id }}"
                        data-active="{{ $product->is_active ? '1' : '0' }}"
                        data-name="{{ $product->item_name }}"
                        title="{{ $product->is_active ? 'Deactivate' : 'Activate' }}">
                        <i class="fas {{ $product->is_active ? 'fa-ban' : 'fa-check' }}"></i>
                    </button>
                @endif
                @if (auth()->user()->can('products.delete') || auth()->user()->can('products.edit') || auth()->user()->email === 'admin@admin.com')
                    <button type="button"
                        class="btn-act btn-act-delete delete-product-btn prod-mcard-btn prod-mcard-btn-del"
                        data-id="{{ $product->id }}"
                        data-name="{{ $product->item_name }}"
                        title="Delete Product">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                @endif
            </div>
        </div>
    </div>
@endforeach
