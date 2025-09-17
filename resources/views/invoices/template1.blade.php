<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; }
        .header { text-align: center; }
        .items { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .items th, .items td { border: 1px solid #ccc; padding: 8px; }
        .footer { margin-top: 30px; text-align: center; font-size: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>{{ $store->name }}</h2>
        <p>{{ $store->address }} | {{ $store->contact }}</p>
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

    <h4>Total: {{ $invoice->total }}</h4>

    <div class="footer">
        Thank you for shopping with us!
    </div>
</body>
</html>
