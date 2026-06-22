@extends('layouts.vendor', ['title' => 'Create Instrument', 'pageTitle' => 'Create Instrument'])

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <div>
            <h3 class="section-title">Add New Instrument</h3>
            <p class="admin-section-subtitle">Create a new product for your shop.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="admin-alert error" style="margin-bottom:18px;">
            <ul style="margin-left:18px;">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('vendor.instruments.store') }}" enctype="multipart/form-data" class="vendor-product-form">
        @csrf

        <div class="admin-form-grid">
            {{-- MAIN CATEGORY --}}
            <div class="admin-form-group">
                <label for="parentCategory">Main Category</label>
                <select id="parentCategory" class="admin-input" required>
                    <option value="">Select Main Category</option>
                    @foreach($categories->whereNull('parent_id') as $parent)
                        <option value="{{ $parent->id }}" @selected(old('parent_category_id') == $parent->id)>
                            {{ $parent->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- SUB CATEGORY --}}
            <div class="admin-form-group">
                <label for="childCategory">Sub Category</label>
                <select name="category_id" id="childCategory" class="admin-input" required>
                    <option value="">Select Sub Category</option>
                </select>
            </div>

            <div class="admin-form-group">
                <label for="name">Instrument Name</label>
                <input type="text" id="name" name="name" class="admin-input" value="{{ old('name') }}" required>
            </div>

            <div class="admin-form-group">
                <label for="brand">Brand</label>
                <input type="text" id="brand" name="brand" class="admin-input" value="{{ old('brand') }}">
            </div>

            <div class="admin-form-group">
                <label for="model">Model</label>
                <input type="text" id="model" name="model" class="admin-input" value="{{ old('model') }}">
            </div>

            <div class="admin-form-group">
                <label>Colors</label>
                <input
                    type="text"
                    name="colors"
                    class="admin-input"
                    value="{{ old('colors') }}"
                    placeholder="e.g. Black, White, Red"
                >
                <small class="text-muted">Separate multiple colors with commas.</small>
            </div>

            <div class="admin-form-group">
                <label for="quantity">Quantity</label>
                <input type="number" id="quantity" name="quantity" class="admin-input" min="0" value="{{ old('quantity', 1) }}" required>
            </div>

            <div class="admin-form-group checkout-field--full" style="grid-column: span 2;">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="admin-input" rows="5" placeholder="Write product details...">{{ old('description') }}</textarea>
            </div>
        </div>

        <div class="admin-card" style="margin-top:20px; padding:18px; background:#fafafa;">
            <h4 style="font-size:16px; font-weight:800; margin-bottom:14px;">Selling Information</h4>

            <div class="admin-form-grid">
                <div class="admin-form-group">
                    <label class="admin-check">
                        <input type="checkbox" name="is_for_sale" value="1" checked hidden>
                        <span class="admin-check__box">✓</span>
                        <span>This item is for sale</span>
                    </label>
                </div>

                <div class="admin-form-group">
                    <label for="sale_price">Sale Price</label>
                    <input type="number" step="0.01" id="sale_price" name="sale_price" class="admin-input" value="{{ old('sale_price') }}" placeholder="0.00">
                </div>

                <div class="admin-form-group">
                    <label for="status">Status</label>
                    <select name="status" id="status" class="admin-input">
                        @foreach(['available','sold','maintenance','inactive'] as $s)
                            <option value="{{ $s }}" @selected(old('status', 'available') == $s)>
                                {{ ucfirst($s) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="admin-form-group">
                    <label for="images">Product Images</label>
                    <input type="file" id="images" name="images[]" class="admin-input" multiple accept="image/*">
                </div>
            </div>

            <div id="imagePreview" class="preview-grid" style="margin-top:16px;"></div>
        </div>

        <div style="display:flex; gap:12px; margin-top:22px; flex-wrap:wrap;">
            <button class="admin-btn primary" type="submit">Save Instrument</button>
            <a href="{{ route('vendor.instruments.index') }}" class="admin-btn secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const categories = @json($categories);
    const parentSelect = document.getElementById('parentCategory');
    const childSelect = document.getElementById('childCategory');
    const selectedChildId = "{{ old('category_id') }}";

    function loadChildren(parentId) {
        childSelect.innerHTML = '<option value="">Select Sub Category</option>';

        const children = categories.filter(c => String(c.parent_id) === String(parentId));

        if (children.length) {
            children.forEach(child => {
                const option = document.createElement('option');
                option.value = child.id;
                option.textContent = child.name;

                if (String(child.id) === String(selectedChildId)) {
                    option.selected = true;
                }

                childSelect.appendChild(option);
            });
        }
    }

    parentSelect.addEventListener('change', function () {
        loadChildren(this.value);
    });

    if (parentSelect.value) {
        loadChildren(parentSelect.value);
    }

    const imageInput = document.getElementById('images');
    const preview = document.getElementById('imagePreview');

    imageInput?.addEventListener('change', function () {
        preview.innerHTML = '';

        Array.from(this.files).forEach(file => {
            const reader = new FileReader();
            reader.onload = function (e) {
                const card = document.createElement('div');
                card.className = 'preview-card';
                card.innerHTML = `<img src="${e.target.result}" alt="preview">`;
                preview.appendChild(card);
            };
            reader.readAsDataURL(file);
        });
    });
</script>
@endpush