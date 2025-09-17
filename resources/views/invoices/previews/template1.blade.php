<div style="font-family: 'Courier New', monospace; font-size: 11px; line-height: 1.4; background: #fff; padding: 12px; border: 1px solid #ddd; border-radius: 4px; max-width: 300px; margin: 0 auto;">
    <div class="text-center">
        @if($storeInfo->logo)
            <img src="{{ asset('storage/'.$storeInfo->logo) }}" alt="Logo" class="store-logo" style="max-height: 40px; max-width: 120px; display: block; margin: 0 auto 5px;">
        @endif
        <div class="store-name" style="font-weight: bold; font-size: 16px; margin: 2px 0;">{{ $storeInfo->name ?? 'MYPOS STORE' }}</div>
        <div class="store-address" style="font-size: 10px; margin: 2px 0;">{{ $storeInfo->address ?? '123 Main Street, City, Country' }}</div>
        <div class="store-contact" style="font-size: 10px; margin: 2px 0;">{{ $storeInfo->contact ?? 'Phone: +123 456 7890' }}</div>
        @if($storeInfo->email)
            <div class="store-email" style="font-size: 10px; margin: 2px 0;">{{ $storeInfo->email }}</div>
        @endif
        @if($storeInfo->website)
            <div class="store-website" style="font-size: 10px; margin: 2px 0;">{{ $storeInfo->website }}</div>
        @endif
    </div>

    <hr style="border: 0.5px dashed #aaa; margin: 8px 0;">

    <div class="text-center" style="font-size: 12px; margin: 5px 0;">
        <strong>INVOICE #INV-001</strong><br>
        <small>Date: {{ now()->format('d/m/Y h:i A') }}</small>
    </div>

    <hr style="border: 0.5px dashed #aaa; margin: 8px 0;">

    <div style="font-size: 11px;">
        <div style="display: flex; justify-content: space-between; margin: 4px 0;">
            <span>Item</span>
            <span>Qty</span>
            <span>Price</span>
        </div>
        <div style="display: flex; justify-content: space-between; margin: 4px 0;">
            <span>Coffee Latte</span>
            <span>1</span>
            <span>$4.50</span>
        </div>
        <div style="display: flex; justify-content: space-between; margin: 4px 0;">
            <span>Croissant</span>
            <span>2</span>
            <span>$3.00</span>
        </div>
    </div>

    <hr style="border: 0.5px dashed #aaa; margin: 8px 0;">

    <div style="display: flex; justify-content: space-between; font-weight: bold; font-size: 12px; margin: 5px 0;">
        <span>TOTAL</span>
        <span>$7.50</span>
    </div>

    <div class="text-center" style="margin-top: 10px; font-size: 10px;">
        <strong>THANK YOU!</strong><br>
        <small>Please keep this receipt for your records.</small>
    </div>
</div>