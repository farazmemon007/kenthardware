@forelse ($products as $key => $product)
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
    <tr id="product-row-{{ $product->id }}" class="{{ $product->is_active ? '' : 'row-inactive' }}">
        <td class="text-center"><input type="checkbox" class="selectProduct row-check" value="{{ $product->id }}"></td>
        <td class="text-center text-muted" style="font-size:12.5px; font-weight:600;">{{ $products->firstItem() + $key }}</td>
        <td class="text-center">
            @if(!empty($product->item_number))
                <div class="mb-1"><span class="badge bg-primary text-white font-monospace" style="font-size:11.5px;">#{{ $product->item_number }}</span></div>
            @endif
            <span class="item-code">{{ $product->item_code }}</span>
        </td>
        <td class="text-center">
            @if ($product->image)
                <img src="{{ asset('uploads/products/' . $product->image) }}"
                    alt="{{ $product->item_name }}" class="product-img">
            @else
                <div class="no-img-badge"><i class="fas fa-image"></i></div>
            @endif
        </td>
        <td class="td-item-details">
            <div class="item-name">{{ $product->item_name }}</div>
            <div class="item-meta">
                @if($product->category_relation)
                    <span class="meta-chip"><i class="fas fa-list" style="font-size:.65rem;"></i> {{ $product->category_relation->name }}</span>
                @endif
                @if($product->brand)
                    <span class="meta-chip"><i class="fas fa-trademark" style="font-size:.65rem;"></i> {{ $product->brand->name }}</span>
                @endif
            </div>
        </td>
        <td class="text-center">
            <span class="stock-badge {{ $stockClass }}">
                <i class="fas fa-cubes"></i>
                {{ $stockDisplay }}
                <span class="stock-unit">{{ $stockUnit }}</span>
            </span>
        </td>
        @if ($canViewProductCost)
            <td class="price-purchase text-end">Rs. {{ number_format($tradePrice, 2) }}</td>
        @endif
        <td class="text-center">
            <span class="badge bg-light text-dark border px-1.5 py-0.5 font-monospace fw-bold" style="font-size: 12.5px;" title="Sky P-Code">
                {{ $product->p_code ?: \App\Services\PCodeService::encode($retailPrice) }}
            </span>
        </td>
        <td class="text-center">
            <span class="badge bg-light text-dark border px-1.5 py-0.5 font-monospace fw-bold" style="font-size: 12.5px;" title="Rot P-Code">
                {{ $product->rot_p_code ?: \App\Services\PCodeService::encode((float)($product->wholesale_price ?? 0)) }}
            </span>
        </td>
        <td class="text-center">
            @if($product->is_active)
                <span class="status-active" id="status-badge-{{ $product->id }}">Active</span>
            @else
                <span class="status-inactive" id="status-badge-{{ $product->id }}">Inactive</span>
            @endif
        </td>
        <td>
            <div class="action-group align-items-center justify-content-center">
                <input type="radio" class="form-check-input row-matrix-radio d-none" name="row_matrix_radio" id="rowMatrixRadio_{{ $product->id }}" data-id="{{ $product->id }}">
                <button type="button" class="btn-act btn-act-view viewProductBtn"
                    data-id="{{ $product->id }}" title="View Matrix & Details (F8)">
                    <i class="fas fa-eye"></i>
                </button>
                @if (auth()->user()->can('products.edit') || auth()->user()->email === 'admin@admin.com')
                    <a href="{{ route('products.edit', $product->id) }}"
                        class="btn-act btn-act-edit" title="Edit Product">
                        <i class="fas fa-pencil-alt"></i>
                    </a>
                @endif
                <button type="button"
                    class="btn-act btn-act-barcode openLabelPrintModalBtn"
                    data-id="{{ $product->id }}"
                    title="Print 38x26mm Labels (Ctrl+F10)">
                    <i class="fas fa-barcode"></i>
                </button>
                @if (auth()->user()->can('products.edit') || auth()->user()->email === 'admin@admin.com')
                    <button type="button"
                        class="btn-act {{ $product->is_active ? 'btn-act-deact' : 'btn-act-act' }} toggle-active-btn"
                        data-id="{{ $product->id }}"
                        data-active="{{ $product->is_active ? '1' : '0' }}"
                        data-name="{{ $product->item_name }}"
                        title="{{ $product->is_active ? 'Deactivate' : 'Activate' }}">
                        <i class="fas {{ $product->is_active ? 'fa-ban' : 'fa-check' }}"></i>
                    </button>
                @endif
                @if (auth()->user()->can('products.delete') || auth()->user()->can('products.edit') || auth()->user()->email === 'admin@admin.com')
                    <button type="button"
                        class="btn-act btn-act-delete delete-product-btn"
                        data-id="{{ $product->id }}"
                        data-name="{{ $product->item_name }}"
                        title="Delete Product">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                @endif
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="{{ $canViewProductCost ? 11 : 10 }}" class="text-center py-4 text-muted">
            <i class="fas fa-box-open fa-lg mb-2 d-block"></i>
            No products found matching your search.
        </td>
    </tr>
@endforelse
