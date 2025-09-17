<!DOCTYPE html>
<html>
<head>
    <title>Invoice - {{ $sale->invoice_no }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            margin: 0;
            padding: 40px;
            color: #222;
            font-size: 16px;
            line-height: 1.5;
        }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            background: #fff;
        }
        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #eaeaea;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        .company-info {
            max-width: 60%;
        }
        p{margin: 0px;}
        .company-name {
            font-size: 22px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        .contact-info {
            font-size: 14px;
            color: #555;
        }
        .logo {
            max-width: 100px;
            max-height: 100px;
        }
        /* Invoice Title */
        .invoice-title {
            text-align: right;
            font-size: 26px;
            font-weight: bold;
            color: #2c3e50;
        }
        /* Details */
        .details-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }
        .box {
            flex: 1;
            padding: 15px;
            border: 1px solid #eaeaea;
            border-radius: 4px;
            font-size: 16px;
        }
        .box:not(:last-child) {
            margin-right: 20px;
        }
        .box-title {
            font-weight: bold;
            margin-bottom: 10px;
            color: #2c3e50;
            font-size: 16px;
        }
        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        table th {
            background: #f8f9fa;
            padding: 5px;
            text-align: left;
            font-weight: bold;
            border-bottom: 1px solid #eaeaea;
        }
        table td {
            padding: 5px;
            border-bottom: 1px solid #f1f1f1;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .total-row td {
            font-weight: bold;
            border-top: 2px solid #eaeaea;
        }
        /* Notes */
        .info-section {
            display: flex;
            margin-top: 10px;
            gap: 10px;
        }
        .info-box {
            flex: 1;
            border: 1px solid #eaeaea;
            border-radius: 4px;
            padding: 10px;
            font-size: 14px;
        }
        .info-box p{
            font-size: 14px;
            padding: 0px;
            margin: 0px;
        }
        .info-box .box-title {
            font-size: 14px;
            margin-bottom: 8px;
        }
        /* Footer */
        .footer {
            margin-top: 10px;
            text-align: center;
            font-size: 12px;
            color: #666;
            border-top: 1px solid #eaeaea;
            padding-top: 15px;
        }
        .thank-you {
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 0px;
            color: #2c3e50;
        }
        @media print {
            body { padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <!-- Header -->
        <div class="header">
            <div class="company-info">
                <div class="company-name">{{ $storeInfo->name }}</div>
                <div class="contact-info">
                    <div>{{ $storeInfo->address }}</div>
                    <div>Phone: {{ $storeInfo->contact }}</div>
                    <div>Email: {{ $storeInfo->email }}</div>
                    @if($storeInfo->website)
                        <div>Web: {{ $storeInfo->website }}</div>
                    @endif
                </div>
            </div>
            <div style="text-align: right;">
                <div class="invoice-title">INVOICE</div>
                @if($storeInfo->logo)
                    <img src="{{ asset('storage/' . $storeInfo->logo) }}" class="logo" alt="Logo">
                @endif
            </div>
        </div>

        <!-- Details -->
        <div class="details-row">
            <div class="box">
                <div class="box-title">Bill To</div>
                <p><strong>{{ $sale->customer->name }}</strong> ({{ $sale->customer->customer_code }})</p>
                <p>{{ $sale->customer->address }}</p>
                <p>Phone: {{ $sale->customer->phone }}</p>
                <p>Email: {{ $sale->customer->email }}</p>
            </div>
            <div class="box">
                <p style="font-size: 20px;"><strong>Invoice No:</strong> {{ $sale->invoice_no }}</p>
                <p><strong>Date:</strong> {{ $sale->sale_date->format('d M Y') }}</p>
                <p><strong>Status:</strong> 
                    @if($sale->due_amount == 0)
                        <span style="color: green;">Paid</span>
                    @else
                        <span style="color: orange;">Partial</span>
                    @endif
                </p>
                <div>
                    {!! DNS1D::getBarcodeHTML($sale->invoice_no, 'C128', 2, 50) !!}
                </div>
            </div>
        </div>

        <!-- Products -->
        <table>
            <thead>
                <tr>
                    <th width="10%">ID</th>
                    <th width="35%">Product</th>
                    <th width="10%" class="text-center">Size/Spec</th>
                    <th width="10%" class="text-center">Qty</th>
                    <th width="15%" class="text-right">Unit Price</th>
                    <th width="10%" class="text-right">Discount</th>
                    <th width="15%" class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->items as $item)
                <tr>
                    <td>{{ $item->product->product_id }}</td>
                    <td>
                        {{ $item->product->name }}
                    </td>
                    <td class="text-center">{{ $item->product->size }}</td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-right">BDT {{ number_format($item->unit_price, 2) }}</td>
                    <td class="text-right">
                        {{-- Show discount as percentage or amount --}}
                        @if($item->discount <= 100)
                            {{ $item->discount }}%
                        @else
                            BDT {{ number_format($item->discount, 2) }}
                        @endif
                    </td>
                    <td class="text-right">BDT {{ number_format($item->subtotal, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        </tbody>
</table>

<!-- Totals Section (moved OUTSIDE the table) -->
<div class="totals" style="margin-top:0px; display: flex; justify-content: space-between; font-size: 15px; gap: 40px;">
    <!-- Left Column: Paid & Due -->
    <div style="flex: 1; max-width: 320px;">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="padding: 2px 0;">Paid</td>
                <td style="padding: 2px 0; text-align: right;">
                    BDT {{ number_format($sale->paid_amount, 2) }}
                </td>
            </tr>
            <tr>
                <td style="padding: 2px 0; font-weight: bold; color: #b22222;">Due</td>
                <td style="padding: 2px 0; text-align: right; font-weight: bold; color: #b22222;">
                    BDT {{ number_format($sale->due_amount, 2) }}
                </td>
            </tr>
            @if($sale->due_amount > 0)
            <tr>
                <td colspan="6" style="padding-top: 4px; font-size: 16px; color: #555;">
                    <em>In words: {{ $dueInWords }}</em>
                </td>
            </tr>
            @endif
        </table>  
    </div>

    <!-- Right Column: Subtotal, Discount, Total -->
    <div style="flex: 1; max-width: 220px; margin-left: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="padding: 2px 0;">Subtotal</td>
                <td style="padding: 2px 0; text-align: right;">
                    BDT {{ number_format($sale->total_amount + $sale->discount, 2) }}
                </td>
            </tr>
            <tr>
                <td style="padding: 2px 0;">Discount</td>
                <td style="padding: 2px 0; text-align: right;">
                    - BDT {{ number_format($sale->discount, 2) }}
                </td>
            </tr>
            <tr>
                <td style="padding: 6px 0; font-weight: bold;">Total</td>
                <td style="padding: 6px 0; text-align: right; font-weight: bold;">
                    BDT {{ number_format($sale->total_amount, 2) }}
                </td>
            </tr>
        </table>
    </div>

</div>
            
        <!-- Extra Info -->
        <div class="info-section">
            @if($storeInfo->bank_acc_no)
            <div class="info-box">
                <div class="box-title">For Bank Transfer Use:</div>
                <p><strong>Account:</strong> {{ $storeInfo->bank_acc_name }}</p>
                <p><strong>No:</strong> {{ $storeInfo->bank_acc_no }}</p>
                <p><strong>Branch:</strong> {{ $storeInfo->bank_branch }}</p>
                @if($storeInfo->bank_routing_no)
                    <p><strong>Routing:</strong> {{ $storeInfo->bank_routing_no }}</p>
                @endif
            </div>
            @endif
            <div class="info-box">
                <p><strong>Terms:</strong></p>
                <p>1. Check products upon delivery</p>
                <p>2. Payment due in 15 days</p>
            </div>
        </div>
        <!-- Signature Section -->
        <div class="signature-section" style="display: flex; justify-content: space-between; margin-top: 40px; font-size: 13px;">
            <div>Prepared By: ______________________</div>
            <div>Received By: ______________________</div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="thank-you">Thank you for your business!</div>
            <div style="display: flex; justify-content: space-between; margin-top: 8px;">
                <div style="text-align: left;">
                    <p>For queries, contact: {{ $storeInfo->contact }}</p>
                </div>
                <div style="text-align: right;">
                    <p>Generated on {{ now()->format('d M Y h:i A') }} | MyPOS by WebRiaj</p>
                </div>
            </div>
        </div>
        <!-- No Print Buttons -->
        <div class="no-print" style="margin-top: 20px; text-align: center;">
            <button onclick="window.print()">Print</button>
            <a href="{{ route('sales.pdf', $sale->id) }}">Download PDF</a>
            <a href="{{ route('sales.index') }}">Back to Sales</a>
        </div>
    </div>
</body>
</html>
