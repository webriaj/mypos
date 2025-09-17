<div style="font-family: 'Poppins', sans-serif; font-size: 12px; line-height: 1.5; background: linear-gradient(135deg, #6e8efb, #a777e3); color: white; padding: 25px; border-radius: 12px; max-width: 420px; margin: 0 auto; box-shadow: 0 4px 15px rgba(0,0,0,0.15);">
    <div class="text-center mb-4">
        @if($storeInfo->logo)
            <img src="{{ asset('storage/'.$storeInfo->logo) }}" alt="Logo" class="store-logo" style="max-height: 70px; max-width: 160px; display: block; margin: 0 auto 15px; filter: brightness(0) invert(1);">
        @endif
        <h1 class="store-name" style="margin: 0 0 8px; font-weight: 700; font-size: 24px; letter-spacing: -0.5px;">{{ $storeInfo->name ?? 'MYPOS STORE' }}</h1>
        <p class="store-address" style="margin: 4px 0; font-size: 11px; opacity: 0.9;">{{ $storeInfo->address ?? '123 Main Street, City, Country' }}</p>
        <p class="store-contact" style="margin: 4px 0; font-size: 11px; opacity: 0.9;">{{ $storeInfo->contact ?? 'Phone: +123 456 7890' }}</p>
    </div>

    <div style="background: rgba(255,255,255,0.1); padding: 15px; border-radius: 8px; backdrop-filter: blur(5px);">
        <div style="display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 13px;">
            <strong>INVOICE #INV-001</strong>
            <span>{{ now()->format('F j, Y') }}</span>
        </div>

        <div style="background: rgba(255,255,255,0.08); padding: 12px; border-radius: 6px; margin: 10px 0;">
            <div style="display: flex; justify-content: space-between; padding: 6px 0; border-bottom: 1px solid rgba(255,255,255,0.15);">
                <span>Product</span>
                <span>Amount</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 6px 0;">
                <span>Wireless Earbuds</span>
                <span>$89.99</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 6px 0;">
                <span>Phone Case</span>
                <span>$24.99</span>
            </div>
        </div>

        <div style="text-align: right; margin-top: 12px;">
            <div style="display: flex; justify-content: space-between; padding: 6px 0; font-weight: 500;">
                <span>Subtotal</span>
                <span>$114.98</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 6px 0; font-weight: 500;">
                <span>Shipping</span>
                <span>$5.00</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 10px 0; font-size: 16px; font-weight: 700; border-top: 1px solid rgba(255,255,255,0.2); margin-top: 8px;">
                <span>TOTAL</span>
                <span>$119.98</span>
            </div>
        </div>
    </div>

    <div class="text-center" style="font-size: 11px; opacity: 0.85; margin-top: 15px;">
        <div class="store-email" style="margin: 4px 0;">{{ $storeInfo->email ?? 'hello@example.com' }}</div>
        @if($storeInfo->website)
            <div class="store-website" style="margin: 4px 0;">{{ $storeInfo->website }}</div>
        @endif
        <div style="margin-top: 10px; font-style: italic;">
            Thank you for shopping with us!
        </div>
    </div>
</div>