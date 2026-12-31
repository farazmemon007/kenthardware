<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $showSerial = request()->input('show_serial', '1') !== '0';
        $showPCode = request()->input('show_pcode', '1') !== '0';
        $showLocation = request()->input('show_location', '1') !== '0';
        $showBarcode = request()->input('show_barcode', '1') !== '0';
        $fontScale = max(0.6, min(2.0, (float) request()->input('font_scale', 1.0)));
        $labelW = max(20, min(120, (float) request()->input('label_w', 38)));
        $labelH = max(12, min(100, (float) request()->input('label_h', 26)));
        $sizeFactor = max(0.65, min(2.2, $labelH / 26.0));
        $barcodeW = max(12, $labelW - 4);
        $visibleCount = ($showSerial ? 1 : 0) + ($showPCode ? 1 : 0) + ($showLocation ? 1 : 0) + ($showBarcode ? 1 : 0);
        if ($visibleCount === 0) {
            $showSerial = $showPCode = $showLocation = $showBarcode = true;
            $visibleCount = 4;
        }
        $autoBoost = match ($visibleCount) {
            3 => 1.22,
            2 => 1.48,
            1 => 1.80,
            default => 1.00,
        };
        $totalScale = round($autoBoost * $fontScale * $sizeFactor, 3);
        $barcodeScale = min($totalScale, 2.2);
    @endphp
    <title>{{ $product->item_name }} - {{ $layout === 'a4' ? 'A4 Sheet Labels' : $labelW . 'x' . $labelH . 'mm Labels' }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&display=swap" rel="stylesheet">
    <style>
        /* ══════════════════════════════════════════════════════════
           BASE RESET
           ══════════════════════════════════════════════════════════ */
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, "Helvetica Neue", Helvetica, sans-serif;
            background: #f1f5f9;
            color: #000000;
            padding: {{ $layout === 'thermal' ? '15px' : '20px' }};
        }

        /* ══════════════════════════════════════════════════════════
           ON-SCREEN TOOLBAR & GUIDE
           ══════════════════════════════════════════════════════════ */
        .screen-toolbar {
            max-width: 780px;
            margin: 0 auto 16px auto;
            background: #ffffff;
            padding: 12px 18px;
            border-radius: 10px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.06);
            border: 1px solid #e2e8f0;
        }

        .toolbar-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #f1f5f9;
        }

        .toolbar-title-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .toolbar-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: #eff6ff;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            flex-shrink: 0;
            border: 1px solid #bfdbfe;
        }

        .toolbar-title-wrap h2 {
            font-size: 14.5px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 1px;
        }

        .toolbar-title-wrap p {
            font-size: 11px;
            color: #64748b;
        }

        .toolbar-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.15s;
            text-decoration: none;
        }

        .btn-print-main {
            background: #2563eb;
            color: #ffffff;
        }
        .btn-print-main:hover {
            background: #1d4ed8;
            color: #ffffff;
        }

        .btn-outline-cancel {
            background: #ffffff;
            color: #475569;
            border-color: #cbd5e1;
        }
        .btn-outline-cancel:hover {
            background: #f8fafc;
        }

        .toolbar-modes {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .mode-btn-group {
            display: inline-flex;
            background: #f1f5f9;
            border-radius: 8px;
            padding: 3px;
            border: 1px solid #e2e8f0;
        }

        .mode-btn {
            border: none;
            background: transparent;
            padding: 5px 12px;
            font-size: 11.5px;
            font-weight: 600;
            border-radius: 6px;
            color: #475569;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            text-decoration: none;
            transition: all 0.2s;
        }

        .mode-btn.active {
            background: #ffffff;
            color: #2563eb;
            box-shadow: 0 1px 4px rgba(0,0,0,0.08);
        }

        .mode-guide-note {
            font-size: 11px;
            color: #475569;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 6px 12px;
            border-radius: 6px;
            flex: 1;
            min-width: 260px;
        }

        /* ══════════════════════════════════════════════════════════
           PREVIEW & PRINT WRAPPER
           ══════════════════════════════════════════════════════════ */
        .labels-preview-wrap {
            @if($layout === 'a4')
                display: flex;
                flex-wrap: wrap;
                gap: 2mm;
                justify-content: flex-start;
                align-items: flex-start;
                max-width: 194mm;
                margin: 0 auto;
                background: #ffffff;
                padding: 10mm;
                box-shadow: 0 4px 18px rgba(0,0,0,0.08);
                border-radius: 6px;
            @else
                display: flex;
                flex-wrap: wrap;
                gap: 12px;
                justify-content: center;
                align-items: flex-start;
                max-width: 900px;
                margin: 0 auto;
            @endif
        }

        /* ══════════════════════════════════════════════════════════
           EXACT 38mm x 26mm LABEL BOX (3 LINES: SERIAL, PCODE, LOCATION)
           ══════════════════════════════════════════════════════════ */
        .label-sticker {
            width: {{ $labelW }}mm;
            height: {{ $labelH }}mm;
            max-width: {{ $labelW }}mm;
            max-height: {{ $labelH }}mm;
            min-width: {{ $labelW }}mm;
            min-height: {{ $labelH }}mm;
            background: #ffffff;
            border: {{ $layout === 'a4' ? '0.5px dashed #94a3b8' : '1px dashed #cbd5e1' }};
            border-radius: 2px;
            padding: 1.4mm 1.8mm;
            display: flex;
            flex-direction: column;
            justify-content: space-evenly;
            align-items: center;
            text-align: center;
            overflow: hidden;
            box-sizing: border-box;
            position: relative;
            user-select: none;
            text-rendering: geometricPrecision;
            -webkit-font-smoothing: antialiased;
        }

        /* Line 1: Variant Serial No (ITEM #) */
        .sticker-line-serial {
            font-size: {{ round(11.5 * $totalScale, 2) }}pt;
            font-weight: 900;
            color: #000000;
            width: 100%;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            text-align: center;
            line-height: 1.1;
            letter-spacing: 0.3px;
        }

        /* Line 2: P-CODE */
        .sticker-line-2 {
            font-size: {{ round(10 * $totalScale, 2) }}pt;
            font-weight: 800;
            color: #000000;
            width: 100%;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            text-align: center;
            line-height: 1.1;
            letter-spacing: 0.2px;
        }

        /* Line 3: LOCATION */
        .sticker-line-3 {
            font-size: {{ round(8.5 * $totalScale, 2) }}pt;
            font-weight: 700;
            color: #000000;
            width: 100%;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            text-align: center;
            line-height: 1.1;
        }

        .sticker-barcode-wrap {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            margin-top: 0.4mm;
        }
        .sticker-barcode-wrap svg {
            width: 100%;
            max-width: {{ $barcodeW }}mm;
            height: {{ round(min(7.5 * $barcodeScale, $labelH * 0.42), 2) }}mm;
            display: block;
            margin: 0 auto;
        }

        /* ══════════════════════════════════════════════════════════
           PRINT MEDIA QUERIES (SEPARATED FOR THERMAL VS A4)
           ══════════════════════════════════════════════════════════ */
        @if($layout === 'a4')
            @page {
                size: A4 portrait;
                margin: 8mm !important;
            }

            @media print {
                html, body {
                    width: 100% !important;
                    margin: 0 !important;
                    padding: 0 !important;
                    background: #ffffff !important;
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }

                .screen-toolbar, .no-print {
                    display: none !important;
                }

                .labels-preview-wrap {
                    display: flex !important;
                    flex-wrap: wrap !important;
                    gap: 1.5mm !important;
                    justify-content: flex-start !important;
                    align-items: flex-start !important;
                    max-width: 194mm !important;
                    margin: 0 !important;
                    padding: 0 !important;
                    box-shadow: none !important;
                    border: none !important;
                }

                .label-sticker {
                    width: {{ $labelW }}mm !important;
                    height: {{ $labelH }}mm !important;
                    max-width: {{ $labelW }}mm !important;
                    max-height: {{ $labelH }}mm !important;
                    min-width: {{ $labelW }}mm !important;
                    min-height: {{ $labelH }}mm !important;
                    border: 0.4px dashed #94a3b8 !important;
                    page-break-after: auto !important;
                    break-after: auto !important;
                    page-break-inside: avoid !important;
                    break-inside: avoid !important;
                    margin: 0 !important;
                    overflow: hidden !important;
                    padding: 2.2mm 2mm !important;
                    display: flex !important;
                    flex-direction: column !important;
                    justify-content: space-evenly !important;
                    align-items: center !important;
                }
            }
        @else
            @page {
                size: {{ $labelW }}mm {{ $labelH }}mm;
                margin: 0mm !important;
            }

            @media print {
                html, body {
                    width: {{ $labelW }}mm !important;
                    height: auto !important;
                    margin: 0 !important;
                    padding: 0 !important;
                    background: #ffffff !important;
                    overflow: visible !important;
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }

                .screen-toolbar, .no-print {
                    display: none !important;
                }

                .labels-preview-wrap {
                    display: block !important;
                    margin: 0 !important;
                    padding: 0 !important;
                    width: {{ $labelW }}mm !important;
                    box-shadow: none !important;
                    border: none !important;
                    background: transparent !important;
                }

                .label-sticker {
                    width: {{ $labelW }}mm !important;
                    height: {{ $labelH }}mm !important;
                    max-width: {{ $labelW }}mm !important;
                    max-height: {{ $labelH }}mm !important;
                    min-width: {{ $labelW }}mm !important;
                    min-height: {{ $labelH }}mm !important;
                    border: none !important;
                    page-break-after: always !important;
                    page-break-inside: avoid !important;
                    break-after: page !important;
                    break-inside: avoid !important;
                    margin: 0 !important;
                    overflow: hidden !important;
                    padding: 1.4mm 1.8mm !important;
                    display: flex !important;
                    flex-direction: column !important;
                    justify-content: space-evenly !important;
                    align-items: center !important;
                }

                .label-sticker:last-child {
                    page-break-after: auto !important;
                    break-after: auto !important;
                }
            }
        @endif
    </style>
</head>
<body>

    <!-- On-screen top bar with Print button and Layout Switcher -->
    <div class="screen-toolbar no-print">
        <div class="toolbar-top">
            <div class="toolbar-title-wrap">
                <div class="toolbar-icon">
                    <i class="fas fa-tag"></i>
                </div>
                <div>
                    <h2>{{ $product->item_name }}</h2>
                    <p>Total Labels: <strong>{{ count($labelsToPrint) }}</strong> | Label Size: <strong>{{ $labelW }}mm &times; {{ $labelH }}mm</strong></p>
                </div>
            </div>
            <div class="toolbar-actions">
                <button type="button" class="btn-action btn-outline-cancel" onclick="window.close();">
                    <i class="fas fa-times"></i> Close
                </button>
                <button type="button" class="btn-action btn-print-main" onclick="window.print();">
                    <i class="fas fa-print"></i> Print Labels Now
                </button>
            </div>
        </div>

        <div class="toolbar-modes">
            <div class="mode-btn-group">
                @php
                    $queryParams = request()->query();
                    $thermalParams = array_merge($queryParams, ['layout' => 'thermal']);
                    unset($thermalParams['autoprint']);
                    $a4Params = array_merge($queryParams, ['layout' => 'a4']);
                    unset($a4Params['autoprint']);
                @endphp
                <a href="{{ url()->current() }}?{{ http_build_query($thermalParams) }}" class="mode-btn {{ $layout === 'thermal' ? 'active' : '' }}">
                    <i class="fas fa-receipt"></i> Thermal Roll ({{ $labelW }}&times;{{ $labelH }}mm)
                </a>
                <a href="{{ url()->current() }}?{{ http_build_query($a4Params) }}" class="mode-btn {{ $layout === 'a4' ? 'active' : '' }}">
                    <i class="fas fa-file-alt"></i> A4 Sheet Grid (LaserJet)
                </a>
            </div>

            <div class="mode-guide-note">
                @if($layout === 'a4')
                    <i class="fas fa-info-circle text-primary me-1"></i> <strong>A4 Sheet Mode</strong>: HP LaserJet / Desktop printers will print all labels in a grid on a single A4 page.
                @else
                    <i class="fas fa-info-circle text-primary me-1"></i> <strong>TSC TTP-244 Pro (Thermal Roll)</strong>: Select <em>TSC TTP-244 Pro</em>, Paper: <em>{{ $labelW }}&times;{{ $labelH }}mm</em>, Margins: <em>None</em>, Scale: <em>100%</em>, Headers &amp; footers: <em>Off</em>.
                @endif
            </div>
        </div>
    </div>

    <!-- Labels Container -->
    <div class="labels-preview-wrap">
        @forelse($labelsToPrint as $label)
            <div class="label-sticker">
                @if($showSerial)
                    <!-- Line 1: Variant Serial No (ITEM #) -->
                    <div class="sticker-line-serial">
                        {{ $label['code_serial'] ?: ($label['serial_no'] ?: '—') }}
                    </div>
                @endif

                @if($showPCode)
                    <!-- Line 2: P-CODE -->
                    <div class="sticker-line-2">
                        {{ $label['line_2'] ?: '—' }}
                    </div>
                @endif

                @if($showLocation)
                    <!-- Line 3: LOCATION -->
                    <div class="sticker-line-3">
                        {{ $label['line_3'] ?: '—' }}
                    </div>
                @endif

                @if($showBarcode && !empty($label['barcode_svg']))
                    <!-- Line 4: Scannable Barcode -->
                    <div class="sticker-barcode-wrap">
                        {!! $label['barcode_svg'] !!}
                    </div>
                @endif
            </div>
        @empty
            <div class="no-print" style="text-align: center; padding: 40px; color: #64748b;">
                <p>No labels selected or available to print.</p>
            </div>
        @endforelse
    </div>

    <script>
        // Auto trigger print if requested with ?autoprint=1
        if (new URLSearchParams(window.location.search).get('autoprint') === '1') {
            window.addEventListener('DOMContentLoaded', () => {
                setTimeout(() => {
                    window.print();
                }, 300);
            });
        }
    </script>
</body>
</html>
