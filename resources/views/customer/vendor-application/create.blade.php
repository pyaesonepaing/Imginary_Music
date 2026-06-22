@extends('layouts.store', ['title' => 'Become a Vendor'])

@section('content')
<div class="rv-container page-wrap">
    <section class="page-hero small">
        <div class="page-hero__content">
            <span class="page-badge">Become a Vendor</span>
            <h1>Apply to Open Your Shop</h1>
            <p>Submit your shop details and wait for admin approval.</p>
        </div>
    </section>

    @if(session('success'))
        <div class="rv-alert rv-alert--success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="rv-alert rv-alert--error">{{ session('error') }}</div>
    @endif

    @if($vendorProfile)
        <div class="page-card" style="margin-bottom:20px;">
            <h2>Current Application</h2>
            <p><strong>Shop Name:</strong> {{ $vendorProfile->shop_name }}</p>
            <p><strong>Status:</strong> {{ ucfirst($vendorProfile->status) }}</p>
        </div>
    @endif

    <div class="page-card">
        <form method="POST" action="{{ route('vendor.apply.store') }}" class="contact-form">
            @csrf

            <div class="page-grid2">
                <div>
                    <label>Shop Name</label>
                    <input type="text" name="shop_name" value="{{ old('shop_name', $vendorProfile->shop_name ?? '') }}" required>
                </div>
                <div>
                    <label>Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $vendorProfile->phone ?? auth()->user()->phone) }}">
                </div>
            </div>

            <div style="margin-top:14px;">
                <label>Address</label>
                <textarea name="address" rows="5">{{ old('address', $vendorProfile->address ?? auth()->user()->address) }}</textarea>
            </div>

            <div style="margin-top:18px;">
                <button class="btn-primary">Submit Application</button>
            </div>
        </form>
    </div>
</div>
@endsection
@push('scripts')
<script>
    @if(session('success') || session('error'))
        window.scrollTo({ top: 0, behavior: 'smooth' });
    @endif
</script>
@endpush
@push('scripts')
<script>
    setTimeout(() => {
        document.querySelectorAll('.rv-alert').forEach(el => {
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 500);
        });
    }, 3000);
</script>
@endpush