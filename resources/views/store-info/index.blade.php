@extends('adminlte::page')

@section('title', 'Store Settings')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="text-dark">
                <i class="fas fa-store mr-2"></i> Store Settings
            </h2>
            <p class="text-muted">Customize your store’s branding and invoice appearance.</p>
        </div>
    </div>

    <div class="row">
        <!-- LEFT COLUMN: Store Info Form -->
        <div class="col-md-6">
            <div class="card card-outline card-primary shadow-sm">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i> Store Information
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('store.info.update') }}" method="POST" enctype="multipart/form-data" id="storeInfoForm">
                        @csrf

                        <!-- Logo Upload -->
                        <div class="form-group">
                            <label><i class="fas fa-image mr-1"></i> Store Logo</label>
                            <div class="custom-file">
                                <input type="file" name="logo" class="custom-file-input" id="logoInput" onchange="previewLogo(this)">
                                <label class="custom-file-label" for="logoInput">Choose logo image (PNG, JPG)</label>
                            </div>
                            @if($storeInfo->logo)
                                <img id="logoPreview" src="{{ asset('storage/'.$storeInfo->logo) }}" alt="Store Logo" class="mt-3 img-fluid rounded" style="max-height: 80px;">
                            @else
                                <img id="logoPreview" class="mt-3 img-fluid rounded" style="max-height: 80px; display: none;">
                            @endif
                        </div>

                        <!-- Store Name -->
                        <div class="form-group">
                            <label><i class="fas fa-signature mr-1"></i> Store Name</label>
                            <input type="text" name="name" value="{{ $storeInfo->name }}" class="form-control form-control-lg live-input" data-target=".store-name" placeholder="e.g. MYPOS Store">
                        </div>

                        <!-- Address -->
                        <div class="form-group">
                            <label><i class="fas fa-map-marker-alt mr-1"></i> Address</label>
                            <textarea name="address" class="form-control live-input" data-target=".store-address" rows="3" placeholder="Enter full store address">{{ $storeInfo->address }}</textarea>
                        </div>

                        <!-- Contact -->
                        <div class="form-group">
                            <label><i class="fas fa-phone mr-1"></i> Contact Number</label>
                            <input type="text" name="contact" value="{{ $storeInfo->contact }}" class="form-control live-input" data-target=".store-contact" placeholder="e.g. +123 456 7890">
                        </div>

                        <!-- Email -->
                        <div class="form-group">
                            <label><i class="fas fa-envelope mr-1"></i> Email</label>
                            <input type="email" name="email" value="{{ $storeInfo->email }}" class="form-control live-input" data-target=".store-email" placeholder="store@example.com">
                        </div>

                        <!-- Website -->
                        <div class="form-group">
                            <label><i class="fas fa-globe mr-1"></i> Website (Optional)</label>
                            <input type="text" name="website" value="{{ $storeInfo->website }}" class="form-control live-input" data-target=".store-website" placeholder="https://yourstore.com">
                        </div>
                        <!-- Bank Account Number -->
<div class="form-group">
    <label><i class="fas fa-university mr-1"></i> Bank Account No</label>
    <input type="text" name="bank_acc_no" value="{{ $storeInfo->bank_acc_no }}" class="form-control" placeholder="e.g. 123456789">
</div>

<!-- Bank Account Name -->
<div class="form-group">
    <label><i class="fas fa-user-tie mr-1"></i> Account Holder Name</label>
    <input type="text" name="bank_acc_name" value="{{ $storeInfo->bank_acc_name }}" class="form-control" placeholder="e.g. John Doe">
</div>

<!-- Bank Branch -->
<div class="form-group">
    <label><i class="fas fa-code-branch mr-1"></i> Bank Branch</label>
    <input type="text" name="bank_branch" value="{{ $storeInfo->bank_branch }}" class="form-control" placeholder="e.g. Dhaka Branch">
</div>

<!-- Bank Routing No -->
<div class="form-group">
    <label><i class="fas fa-random mr-1"></i> Bank Routing No</label>
    <input type="text" name="bank_routing_no" value="{{ $storeInfo->bank_routing_no }}" class="form-control" placeholder="e.g. 012345678">
</div>

<!-- Social Link -->
<div class="form-group">
    <label><i class="fas fa-share-alt mr-1"></i> Social Link</label>
    <input type="text" name="social_link" value="{{ $storeInfo->social_link }}" class="form-control" placeholder="https://facebook.com/yourstore">
</div>

                        <!-- Hidden Template Field -->
                        <input type="hidden" name="invoice_template" id="invoice_template" value="{{ $storeInfo->invoice_template }}">

                        <div class="text-right mt-4">
                            <button type="submit" class="btn btn-lg btn-primary px-5">
                                <i class="fas fa-save mr-1"></i> Save Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN: Invoice Template Previews -->
        <div class="col-md-6">
            <div class="card card-outline card-info shadow-sm">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-file-invoice mr-1"></i> Invoice Templates
                    </h3>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">Click to preview and select your preferred invoice design.</p>

                    <div class="row">
                        @foreach(['template1','template2','template3'] as $template)
                            <div class="col-12 col-sm-6 mb-3">
                                <div class="card h-100 template-card clickable-card {{ $storeInfo->invoice_template == $template ? 'selected' : '' }}"
                                     data-template="{{ $template }}"
                                     onclick="selectTemplate('{{ $template }}', this)"
                                     style="border-radius: 12px; transition: all 0.2s ease-in-out; cursor: pointer;"
                                     onmouseover="this.style.transform='scale(1.02)'" 
                                     onmouseout="this.style.transform='scale(1)'">
                                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                        <span class="font-weight-bold text-uppercase" style="font-size: 0.85rem;">{{ ucfirst($template) }}</span>
                                        @if($storeInfo->invoice_template == $template)
                                            <span class="badge badge-primary">Selected</span>
                                        @endif
                                    </div>
                                    <div class="card-body p-2" style="background: #fafafa; min-height: 200px;">
                                        @include("invoices.previews.$template", ['storeInfo' => $storeInfo])
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function selectTemplate(template, cardElement) {
        // Update hidden field
        document.getElementById('invoice_template').value = template;

        // Remove 'selected' class and badge from all cards
        document.querySelectorAll('.template-card').forEach(card => {
            card.classList.remove('selected');
            let badge = card.querySelector('.badge');
            if (badge) badge.remove();
        });

        // Add 'selected' class and badge to clicked card
        cardElement.classList.add('selected');
        let header = cardElement.querySelector('.card-header');
        let badge = document.createElement('span');
        badge.className = 'badge badge-primary';
        badge.textContent = 'Selected';
        header.appendChild(badge);

        // Optional: Add visual border via class (not inline style)
        // See CSS below
    }

    // Live text update
    document.querySelectorAll('.live-input').forEach(input => {
        input.addEventListener('input', function() {
            let targets = document.querySelectorAll(this.dataset.target);
            targets.forEach(t => {
                if (t.tagName === 'IMG') {
                    t.src = this.value;
                } else {
                    t.textContent = this.value || t.dataset.placeholder || '';
                }
            });
        });
    });

    // Logo live preview
    function previewLogo(input) {
        let file = input.files[0];
        if (file) {
            let reader = new FileReader();
            reader.onload = function(e) {
                let preview = document.getElementById('logoPreview');
                preview.src = e.target.result;
                preview.style.display = "block";

                // Update all invoice logo previews
                document.querySelectorAll('.store-logo').forEach(img => {
                    img.src = e.target.result;
                });
            }
            reader.readAsDataURL(file);

            // Update file label
            let fileName = file.name;
            input.nextElementSibling.textContent = fileName;
        }
    }

    // Initialize on load (optional, if JS rendered after DOM)
    document.addEventListener('DOMContentLoaded', function() {
        let currentTemplate = document.getElementById('invoice_template').value;
        if (currentTemplate) {
            document.querySelectorAll('.template-card').forEach(card => {
                if (card.dataset.template === currentTemplate) {
                    card.classList.add('selected');
                    let header = card.querySelector('.card-header');
                    let badge = document.createElement('span');
                    badge.className = 'badge badge-primary';
                    badge.textContent = 'Selected';
                    header.appendChild(badge);
                }
            });
        }
    });
</script>
@endpush

@push('styles')
<style>
    .clickable-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .template-card {
        border: 3px solid #e9ecef;
    }

    .template-card.selected {
        border-color: #007bff !important;
        box-shadow: 0 0 0 2px rgba(0,123,255,0.25);
    }

    .card-body {
        font-size: 0.875rem;
    }

    .custom-file-label::after {
        content: "Browse";
    }
</style>
@endpush