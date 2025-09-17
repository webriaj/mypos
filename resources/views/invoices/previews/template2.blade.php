<div style="font-family: 'Segoe UI', sans-serif; font-size: 12px; line-height: 1.6; background: #fafafa; padding: 20px; border: 1px solid #eee; border-radius: 8px; max-width: 400px; margin: 0 auto; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
    <div class="text-center mb-3">
        @if($storeInfo->logo)
            <img src="{{ asset('storage/'.$storeInfo->logo) }}" alt="Logo" class="store-logo" style="max-height: 60px; max-width: 150px; display: block; margin: 0 auto 10px;">
        @endif
        <h2 class="store-name" style="margin: 0 0 5px; font-weight: 600; color: #333;">{{ $storeInfo->name ?? 'MYPOS STORE' }}</h2>
        <p class="store-address" style="margin: 2px 0; font-size: 11px; color: #666;">{{ $storeInfo->address ?? '123 Main Street, City, Country' }}</p>
        <p class="store-contact" style="margin: 2px 0; font-size: 11px; color: #666;">{{ $storeInfo->contact ?? 'Phone: +123 456 7890' }}</p>
        @if($storeInfo->email || $storeInfo->website)
            <p class="store-email" style="margin: 2px 0; font-size: 11px; color: #666;">
                @if($storeInfo->email) {{ $storeInfo->email }} @endif
                @if($storeInfo->website) • <a href="{{ $storeInfo->website }}" style="color: #007bff; text-decoration: none;">Visit Us</a> @endif
            </p>
        @endif
    </div>

    <div style="background: #fff; padding: 15px; border-radius: 6px; margin-bottom: 15px;">
        <div style="display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 13px;">
            <strong>Invoice #INV-001</strong>
            <span>{{ now()->format('M d, Y') }}</span>
        </div>

        <table style="width: 100%; border-collapse: collapse; margin: 10px 0;">
            <thead>
                <tr style="border-bottom: 1px solid #eee;">
                    <th style="text-align: left; padding: 5px 0; font-weight: 600;">Item</th>
                    <th style="text-align: right; padding: 5px 0; font-weight: 600;">Qty</th>
                    <th style="text-align: right; padding: 5px 0; font-weight: 600;">Price</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="padding: 6px 0;">Graphic Design Service</td>
                    <td style="text-align: right; padding: 6px 0;">1</td>
                    <td style="text-align: right; padding: 6px 0;">$120.00</td>
                </tr>
                <tr>
                    <td style="padding: 6px 0;">Consultation Hour</td>
                    <td style="text-align: right; padding: 6px 0;">2</td>
                    <td style="text-align: right; padding: 6px 0;">$80.00</td>
                </tr>
            </tbody>
        </table>

        <div style="text-align: right; margin-top: 10px;">
            <div style="display: flex; justify-content: space-between; padding: 5px 0; font-weight: 500;">
                <span>Subtotal</span>
                <span>$200.00</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 5px 0; font-weight: 500;">
                <span>Tax (5%)</span>
                <span>$10.00</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 8px 0; font-size: 14px; font-weight: 700; border-top: 1px solid #eee; margin-top: 5px;">
                <span>TOTAL</span>
                <span>$210.00</span>
            </div>
        </div>
    </div>

    <div class="text-center" style="font-size: 11px; color: #888; margin-top: 10px;">
        Thank you for your business!<br>
        Questions? Contact us at {{ $storeInfo->email ?? 'support@example.com' }}
    </div>
</div>