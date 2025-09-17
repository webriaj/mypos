<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice</title>
    <style>
        body { font-family: monospace; font-size: 13px; }
        .header, .footer { text-align: center; }
        .items { width: 100%; margin-top: 10px; }
        .items th, .items td { padding: 5px; border-bottom: 1px dashed #000; }
        .total { margin-top: 10px; text-align: right; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h3>{{ $store->name }}</h3>
        <p>{{ $store->address }} | {{ $store->contact }}</p>
    </div>

    <p>Invoice #{{ $invoice->id }} | {{ $invoice->date }}</p>

    <table class="items">
        <thead>
            <tr><th>Item</th><th>Qty</th><th>Price</th><th>Total</th></tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $item)
            <tr>
                <td>{{ $item->name }}</td>
                <td>{{ $item->qty }}</td>
                <td>{{ $item->price }}</td>
                <td>{{ $item->qty * $item->price }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">Total: {{ $invoice->total }}</div>

    <div class="footer">
        --- Thank You! Visit Again ---
    </div>
</body>
</html>
