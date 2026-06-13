<!DOCTYPE html>
<html>

<head>
    <title>វិក្កយបត្រ #{{ $sale->invoice_no }}</title>
    <style>
        body {
            font-family: 'Kantumruy Pro', sans-serif;
            width: 80mm;
            margin: auto;
            padding: 10px;
        }

        .text-center {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .item-row td {
            padding: 5px 0;
            border-bottom: 1px dashed #ddd;
        }

        .total-section {
            margin-top: 10px;
            font-weight: bold;
        }

        @media print {
            .no-print {
                display: none;
            }
        }

        .btn-back {
            padding: 10px 25px;
            font-family: 'Kantumruy Pro', sans-serif;
            font-size: 14px;
            font-weight: 600;
            color: #555;
            background-color: #ffffff;
            border: 1px solid #ddd;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        /* នៅពេលយក Mouse ដាក់ពីលើ (Hover) */
        .btn-back:hover {
            background-color: #f8f9fa;
            color: #222;
            border-color: #bbb;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transform: translateY(-1px);
        }

        /* នៅពេលចុច (Active) */
        .btn-back:active {
            transform: translateY(0);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        /* លាក់ប៊ូតុងពេលព្រីនវិក្កយបត្រ */
        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body onload="window.print()">
    <div class="text-center">
        <h3>LS STORE</h3>
        <p>វិក្កយបត្រ: {{ $sale->invoice_no }}</p>
    </div>

    <table>
        @foreach($sale->saleItems as $item)
        <tr class="item-row">
            <td>{{ $item->product->name }}<br><small>{{ $item->qty }} x ${{ number_format($item->unit_price, 2) }}</small></td>
            <td align="right">${{ number_format($item->subtotal, 2) }}</td>
        </tr>
        @endforeach
    </table>

    <div class="total-section">
        <div style="display: flex; justify-content: space-between;">
            <span>សរុប:</span>
            <span>${{ number_format($sale->total_amount, 2) }}</span>
        </div>
        <div style="display: flex; justify-content: space-between;">
            <span>សរុប (រៀល):</span>
            <span>{{ number_format($sale->total_amount * 4100) }} ៛</span>
        </div>
    </div>

    <div class="text-center" style="margin-top: 20px;">
        <p>សូមអរគុណ!</p>
        <button class="no-print btn-back" onclick="window.location.href='{{ route('pos.index') }}'">
            ត្រឡប់ក្រោយ
        </button>
    </div>
</body>

</html>