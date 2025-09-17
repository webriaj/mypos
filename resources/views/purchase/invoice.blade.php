<h3>Purchase Invoice</h3>
<p>Vendor: {{ $purchase->vendor->name }}</p>
<p>Date: {{ $purchase->purchase_date }}</p>

<table border="1" width="100%">
<thead>
<tr><th>Product</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr>
</thead>
<tbody>
@foreach($purchase->items as $item)
<tr>
<td>{{ $item->product->name }}</td>
<td>{{ $item->quantity }}</td>
<td>{{ $item->price }}</td>
<td>{{ $item->subtotal }}</td>
</tr>
@endforeach
</tbody>
<tfoot>
<tr>
<td colspan="3">Total</td>
<td>{{ $purchase->total_amount }}</td>
</tr>
</tfoot>
</table>
