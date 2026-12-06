@foreach($rows as $r)
    <tr class="qb-item-row {{ !$r['varActive'] ? 'text-muted' : '' }}"
        style="{{ !$r['varActive'] ? 'opacity:0.55;' : '' }}"
        data-id="{{ $r['product_id'] }}"
        data-active="{{ $r['varActive'] ? '1' : '0' }}"
        data-qty="{{ $r['qty'] }}"
        data-edit-url="{{ $r['edit_url'] }}"
        data-print-url="{{ $r['print_url'] }}"
        data-search="{{ $r['search_hay'] }}">
        <td class="col-item-no">{{ $r['item_no'] }}</td>
        <td class="col-full">{{ $r['unique_serial_no'] }}</td>
        <td class="col-full text-center" style="padding: 3px 6px;">
            @if(!empty($r['image_url']))
                <div class="vt-thumb-wrap mx-auto" style="width:34px;height:34px;"
                     onclick="event.stopPropagation(); window.openVariantImageModal('{{ $r['image_url'] }}', '{{ addslashes($r['item_name']) }}', '{{ addslashes($r['item_no'] . ($r['attr_val'] ? ' | ' . $r['attr_val'] : '') . ($r['size_val'] ? ' | ' . $r['size_val'] : '')) }}')"
                     title="Click to view large image">
                    <img src="{{ $r['image_url'] }}" alt="{{ $r['item_name'] }}">
                </div>
            @else
                <div class="vt-thumb-wrap mx-auto" style="width:34px;height:34px;cursor:default;" title="No image">
                    <span class="vt-thumb-empty"><i class="fas fa-image"></i></span>
                </div>
            @endif
        </td>
        <td class="col-full">{{ $r['item_name'] }}</td>
        <td class="col-full">{{ $r['sales_desc'] ?? $r['item_name'] }}</td>
        <td class="col-full">{{ $r['brand_name'] }}</td>
        <td class="col-full">{{ $r['attr_val'] }}</td>
        <td class="col-full">{{ $r['loc_val'] }}</td>
        <td class="col-full text-end">{{ $r['qty_display'] }}</td>
        <td class="col-full">{{ $r['p_code'] }}</td>
        <td class="col-full text-end">{{ $r['price'] }}</td>
    </tr>
@endforeach
