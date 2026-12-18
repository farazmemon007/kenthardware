@foreach ($sales as $sale)
    @php
        $pNames = 'N/A';
        if ($sale->items && $sale->items->count() > 0) {
            $pNames = $sale->items
                ->map(fn($item) => optional($item->product)->item_name ?? '?')
                ->implode(', ');
        } elseif ($sale->product) {
            $pNames = $sale->product;
        }

        $statusBadge = '<span class="badge bg-warning-subtle text-dark border border-warning rounded-pill px-2.5 py-1 fw-bold" style="font-size: 11.5px;">Draft</span>';
        $isExchange = \Illuminate\Support\Str::startsWith($sale->reference ?? '', 'Exchange for');
        
        if ($sale->sale_status === 'posted') {
            if ($sale->is_booking) {
                $statusBadge = '<span class="badge bg-success-subtle text-success border border-success rounded-pill px-2.5 py-1 fw-bold" style="font-size: 11.5px; color: #166534 !important;"><i class="fas fa-check-circle me-1 mr-1"></i>Confirmed Booking</span>';
            } elseif ($isExchange) {
                $statusBadge = '<span class="badge bg-info-subtle text-info border border-info rounded-pill px-2.5 py-1 fw-bold" style="font-size: 11.5px; color: #0369a1 !important;"><i class="fas fa-exchange-alt me-1 mr-1"></i>Exchange</span>';
            } else {
                $statusBadge = '<span class="badge bg-success-subtle text-success border border-success rounded-pill px-2.5 py-1 fw-bold" style="font-size: 11.5px; color: #166534 !important;"><i class="fas fa-check-circle me-1 mr-1"></i>Posted</span>';
            }
        } elseif ($sale->sale_status === 'booked') {
            if ($sale->is_booking) {
                $statusBadge = '<span class="badge bg-warning-subtle text-dark border border-warning rounded-pill px-2.5 py-1 fw-bold" style="font-size: 11.5px;"><i class="fas fa-bookmark me-1 mr-1"></i>Booked</span>';
            } else {
                $statusBadge = '<span class="badge bg-info-subtle text-info border border-info rounded-pill px-2.5 py-1 fw-bold" style="font-size: 11.5px; color: #0369a1 !important;"><i class="fas fa-file-invoice me-1 mr-1"></i>Quotation</span>';
            }
        } elseif ($sale->sale_status === 'returned') {
            $statusBadge = '<span class="badge bg-danger-subtle text-danger border border-danger rounded-pill px-2.5 py-1 fw-bold" style="font-size: 11.5px; color: #991b1b !important;">Returned</span>';
        } elseif ($sale->sale_status == 1) {
            $statusBadge = '<span class="badge bg-danger-subtle text-danger border border-danger rounded-pill px-2.5 py-1 fw-bold" style="font-size: 11.5px; color: #991b1b !important;">Return</span>';
        } elseif ($sale->sale_status === null) {
            $statusBadge = '<span class="badge bg-success-subtle text-success border border-success rounded-pill px-2.5 py-1 fw-bold" style="font-size: 11.5px; color: #166534 !important;">Sale</span>';
        }

        if ($sale->returns && $sale->returns->count() > 0) {
            $statusBadge .= '<br><small class="badge bg-danger-subtle text-danger border border-danger rounded-pill px-2 mt-1 fw-bold" style="font-size: 10.5px; color: #991b1b !important;"><i class="fas fa-undo-alt me-1 mr-1"></i> Partial Return</small>';
        }

        $inline_val = $sale->items ? $sale->items->sum('discount_amount') : 0;
        $bill_amount = $sale->total_bill_amount > 0 ? $sale->total_bill_amount : (float) $sale->per_total;
        $gross_subtotal = $bill_amount + $inline_val;
        $inline_pct = $gross_subtotal > 0 ? ($inline_val / $gross_subtotal) * 100 : 0;

        $collected = $sale->cash - $sale->change;
        $refunded = 0;
        if (isset($isExchange) && $isExchange && $collected <= 0) {
            $refundPayment = \App\Models\CustomerPayment::where('note', 'Refund Paid for POS Exchange #'.$sale->invoice_no)->first();
            if ($refundPayment) {
                $refunded = $refundPayment->amount;
            }
        }
    @endphp

    {{-- Table Row --}}
    <tr>
        <td class="col-inv fw-bold text-nowrap">
            @if ($sale->invoice_no)
                <span class="text-primary fw-bold d-block" style="font-size: 14px; letter-spacing: 0.3px;">{{ $sale->invoice_no }}</span>
                <small class="text-secondary d-block fw-bold" style="font-size: 11.5px;">#{{ $sale->id }}</small>
            @else
                <span class="text-secondary fw-bold" style="font-size: 13.5px;">#{{ $sale->id }}</span>
            @endif
        </td>
        @php
            $isWalkin = empty($sale->customer_id);
            $custName = optional($sale->customer_relation)->customer_name ?: ($sale->walkin_name ?: 'Walk-in Customer');
            $custPhone = optional($sale->customer_relation)->mobile ?: ($sale->walkin_phone ?: '');
            $initial = strtoupper(substr($custName ?: 'W', 0, 1));
        @endphp
        <td class="col-cust text-nowrap">
            <div class="d-flex align-items-center">
                <div class="avatar-circle {{ $isWalkin ? 'bg-secondary text-white' : 'bg-primary text-white' }} fw-bold d-flex align-items-center justify-content-center rounded-circle flex-shrink-0">
                    {{ $initial }}
                </div>
                <div>
                    <span class="fw-bold text-dark d-block" style="font-size: 14px; line-height: 1.25; color: #0f172a !important;">{{ $custName }}</span>
                    @if($isWalkin)
                        <div class="d-flex align-items-center gap-1 mt-0.5">
                            <span class="badge bg-secondary-subtle text-dark border border-secondary-subtle py-0.5 px-1.5 fw-bold" style="font-size: 11px;">Walk-in</span>
                            @if($custPhone)
                                <small class="text-muted fw-bold ms-1" style="font-size: 11.5px;">{{ $custPhone }}</small>
                            @endif
                        </div>
                    @else
                        @if($custPhone)
                            <small class="text-muted fw-bold d-block" style="font-size: 11.5px;">{{ $custPhone }}</small>
                        @endif
                    @endif
                </div>
            </div>
        </td>
        <td class="col-mbill text-dark fw-bold text-nowrap" style="font-size: 13.5px; color: #0f172a !important;">{{ $sale->reference ?: '—' }}</td>
        @php
            $itemPCodes = $sale->items ? $sale->items->map(function($it) {
                return \App\Services\PCodeService::formatCombined($it->p_code, $it->rot_p_code);
            })->filter()->unique()->implode(', ') : '';
        @endphp
        <td class="col-prod" title="{{ $pNames }}" style="font-size: 13.5px;">
            <div class="fw-bold text-dark" style="line-height: 1.3; color: #0f172a !important;">{{ \Illuminate\Support\Str::limit($pNames, 40) }}</div>
            @if(!empty($itemPCodes))
                <span class="badge bg-warning-subtle text-dark border border-warning-subtle py-0.5 px-1.5 mt-1 fw-bold d-inline-block" style="font-size: 11px; color: #78350f !important;" title="P-Code: {{ $itemPCodes }}">P: {{ \Illuminate\Support\Str::limit($itemPCodes, 22) }}</span>
            @endif
        </td>
        <td class="col-qty text-center fw-bold text-dark text-nowrap" style="font-size: 14px; color: #0f172a !important;">
            {{ $sale->total_items > 0 ? $sale->total_items : $sale->qty }}
        </td>
        <td class="col-gross text-end fw-bold text-dark text-nowrap" style="font-size: 14px; color: #0f172a !important;">
            Rs. {{ number_format($gross_subtotal, 2) }}
        </td>
        <td class="col-indisc text-end text-dark text-nowrap" style="font-size: 13.5px;">
            @if ($inline_val > 0)
                <div class="fw-bold text-danger">Rs. {{ number_format($inline_val, 2) }}</div>
                <div class="text-muted small mt-0.5 fw-bold" style="font-size: 11px;">({{ number_format($inline_pct, 1) }}%)</div>
            @else
                <span class="text-muted fw-bold">Rs. 0.00</span>
            @endif
        </td>
        <td class="col-adddisc text-end text-dark text-nowrap" style="font-size: 13.5px;">
            @if ($sale->total_extradiscount > 0)
                @php
                    $add_val = $sale->total_extradiscount;
                    $add_pct = $bill_amount > 0 ? ($add_val / $bill_amount) * 100 : 0;
                @endphp
                <span class="badge rounded-pill border px-2 py-0.5 text-nowrap fw-bold" style="background-color: #fff8e1; color: #92400e; border-color: #ffe082 !important; font-size: 11.5px; display: inline-flex; align-items: center; gap: 4px;">
                    <i class="fas fa-tag" style="font-size: 10px;"></i> Rs. {{ number_format($add_val, 2) }}
                </span>
                <div class="text-muted small mt-0.5 fw-bold" style="font-size: 11px;">({{ number_format($add_pct, 1) }}%)</div>
            @else
                <span class="text-muted fw-bold">Rs. 0.00</span>
            @endif
        </td>
        <td class="col-net text-end fw-bolder text-nowrap" style="font-size: 15px; font-weight: 800 !important; color: #15803d !important;">
            @if (isset($isExchange) && $isExchange)
                @if ($collected > 0)
                    Rs. {{ number_format($collected, 2) }}
                @elseif ($refunded > 0)
                    <span class="text-danger">-Rs. {{ number_format($refunded, 2) }}</span>
                @else
                    Rs. 0.00
                @endif
                <br><span class="badge bg-info text-white border border-info px-1.5 py-0 mt-0.5 fw-bold" style="font-size: 10.5px;"><i class="fas fa-exchange-alt me-1 mr-1"></i>Exchange</span>
            @else
                Rs. {{ number_format($sale->total_net, 2) }}
            @endif
        </td>
        <td class="col-date text-nowrap text-dark fw-bold" style="font-size: 13px; color: #1e293b !important;">
            {{ $sale->created_at->format('d/m/Y') }}
        </td>
        <td class="col-status text-center text-nowrap">{!! $statusBadge !!}</td>
        <td class="col-action text-center text-nowrap">
            <div class="dropdown sale-action-dropdown">
                <button class="btn btn-sm odoo-action-btn btn-premium-action sale-action-toggle" type="button" aria-expanded="false">
                    <i class="fas fa-ellipsis-v small me-1 mr-1"></i> Actions
                </button>
                <ul class="sale-action-menu-content d-none">
                    @can('sales.edit')
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="{{ route('sales.edit', $sale->id) }}">
                                <i class="fas fa-edit text-primary fa-fw"></i> Edit (Simple)
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="{{ route('pos.index') }}?edit_id={{ $sale->id }}">
                                <i class="fas fa-cash-register text-success fa-fw"></i> Edit (POS Sale)
                            </a>
                        </li>
                    @endcan

                    @if ($sale->sale_status === 'draft' || $sale->sale_status === 'booked')
                        @can('sales.create')
                            <li>
                                <form action="{{ route('sales.confirm', $sale->id) }}" method="POST" class="confirm-booking-form">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-success d-flex align-items-center gap-2 py-2 fw-bold confirm-booking-btn">
                                        <i class="fas fa-check-circle fa-fw text-success"></i> 
                                        @if($sale->sale_status === 'booked' && !$sale->is_booking)
                                            Convert to Sale
                                        @else
                                            Confirm Booking
                                        @endif
                                    </button>
                                </form>
                            </li>
                        @endcan
                    @endif

                    <li><hr class="dropdown-divider"></li>

                    @can('sales.view')
                        {{-- <li>
                            <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="{{ route('sales.invoice', $sale->id) }}" target="_blank">
                                <i class="fas fa-file-invoice text-info fa-fw"></i> View Invoice
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="{{ route('sales.invoice', ['id' => $sale->id, 'type' => 'estimate']) }}" target="_blank">
                                <i class="fas fa-calculator text-secondary fa-fw"></i> View Estimate
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="{{ route('sales.dc', $sale->id) }}" target="_blank">
                                <i class="fas fa-shipping-fast text-warning fa-fw"></i> Delivery Challan (DC)
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="{{ route('sales.dc_thermal', $sale->id) }}" target="_blank">
                                <i class="fas fa-truck text-muted fa-fw"></i> DC Thermal
                            </a>
                        </li> --}}
                        @if ($sale->hasMarketShortage())
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="{{ route('sales.market_slip', $sale->id) }}" target="_blank">
                                    <i class="fas fa-shopping-basket text-warning fa-fw"></i> Market Purchase Slip
                                </a>
                            </li>
                        @endif
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="{{ route('sales.receipt', $sale->id) }}" target="_blank">
                                <i class="fas fa-receipt text-success fa-fw"></i> Receipt
                            </a>
                        </li>
                    @endcan

                    @if ($sale->sale_status !== 'returned')
                        @can('sales.create')
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 py-2 text-danger" href="{{ route('sale.add') }}?return_invoice={{ $sale->invoice_no }}">
                                    <i class="fas fa-undo fa-fw"></i> Return Sale
                                </a>
                            </li>
                        @endcan
                    @endif
                </ul>
            </div>
        </td>
    </tr>
@endforeach
