<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; font-size: 14px; }
        .header { display: flex; justify-content: space-between; align-items: center; }
        .items { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .items th, .items td { border: 1px solid #ccc; padding: 10px; }
        .footer { margin-top: 20px; text-align: right; font-size: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h2>{{ $store->name }}</h2>
            <p>{{ $store->address }}<br>{{ $store->contact }}</p>
        </div>
        <div>
            @if($store->logo)
                <img src="{{ public_path('storage/'.$store->logo) }}" width="80">
            @endif
        </div>
    </div>

    <h3>Invoice #{{ $invoice->id }}</h3>
    <p>Date: {{ $invoice->date }}</p>

    <table class="items">
        <thead>
            <tr>
                <th>Item</th><th>Qty</th><th>Price</th><th>Total</th>
            </tr>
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

    <h4 style="text-align:right;">Total: {{ $invoice->total }}</h4>

    <div class="footer">
        Powered by {{ $store->name }}
    </div>
</body>
</html>
