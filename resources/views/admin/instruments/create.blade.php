@extends('layouts.admin', ['title' => 'Create Instrument', 'pageTitle' => 'Create Instrument'])

@section('content')
<div class="card">
    <form action="{{ route('admin.instruments.store') }}" method="POST" enctype="multipart/form-data" class="instrument-form">
        @csrf

        <div class="form-grid">
            <div class="form-group">
                <label for="name">Instrument Name</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}">
                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- MAIN CATEGORY --}}
            <div class="form-group">
                <label for="parent_category_id">Main Category</label>
                <select id="parent_category_id" class="form-control">
                    <option value="">Select Main Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('parent_category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- SUB CATEGORY --}}
            <div class="form-group">
                <label for="category_id">Sub Category</label>
                <select name="category_id" id="category_id" class="form-control">
                    <option value="">Select Sub Category</option>
                </select>
                @error('category_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="brand">Brand</label>
                <input type="text" name="brand" id="brand" class="form-control" value="{{ old('brand') }}">
            </div>

            <div class="form-group">
                <label for="model">Model</label>
                <input type="text" name="model" id="model" class="form-control" value="{{ old('model') }}">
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

            <div class="form-group full-width">
                <label for="description">Description</label>
                <textarea name="description" id="description" rows="4" class="form-control">{{ old('description') }}</textarea>
            </div>

            <div class="admin-form-group">
                <label for="quantity">Quantity</label>
                <input type="number" name="quantity" id="quantity" class="admin-input" min="0" value="{{ old('quantity', 1) }}" required>
                @error('quantity')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="sale_price">Sale Price</label>
                <input type="number" step="0.01" name="sale_price" id="sale_price" class="form-control" value="{{ old('sale_price') }}">
            </div>

            <div class="form-group">
                <label for="rental_price_per_day">Rental Price / Day</label>
                <input type="number" step="0.01" name="rental_price_per_day" id="rental_price_per_day" class="form-control" value="{{ old('rental_price_per_day') }}">
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select name="status" id="status" class="form-control">
                    @foreach(['available', 'rented', 'sold', 'maintenance', 'inactive'] as $status)
                        <option value="{{ $status }}" @selected(old('status', 'available') == $status)>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>
                @error('status')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="images">Images</label>
                <input type="file" name="images[]" id="images" class="form-control" multiple>
                @error('images.*')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group full-width">
                <label class="checkbox-inline">
                    <input type="checkbox" name="is_for_sale" value="1" @checked(old('is_for_sale'))>
                    For Sale
                </label>

                <label class="checkbox-inline">
                    <input type="checkbox" name="is_for_rent" value="1" @checked(old('is_for_rent'))>
                    For Rent
                </label>

                @error('is_for_sale')
                    <small class="text-danger d-block">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div id="imagePreview" class="preview-grid"></div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Create Instrument</button>
            <a href="{{ route('admin.instruments.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const categoryData = @json($categories);
    const parentSelect = document.getElementById('parent_category_id');
    const childSelect = document.getElementById('category_id');
    const selectedChildId = "{{ old('category_id') }}";

    function loadChildren(parentId) {
        childSelect.innerHTML = '<option value="">Select Sub Category</option>';

        const parent = categoryData.find(cat => String(cat.id) === String(parentId));
        if (!parent) return;

        if (parent.children && parent.children.length > 0) {
            parent.children.forEach(child => {
                const option = document.createElement('option');
                option.value = child.id;
                option.textContent = child.name;

                if (String(child.id) === String(selectedChildId)) {
                    option.selected = true;
                }

                childSelect.appendChild(option);
            });
        } else {
            const option = document.createElement('option');
            option.value = parent.id;
            option.textContent = parent.name;
            option.selected = true;
            childSelect.appendChild(option);
        }
    }

    parentSelect.addEventListener('change', function () {
        loadChildren(this.value);
    });

    if (parentSelect.value) {
        loadChildren(parentSelect.value);
    }

    // image preview
    const imageInput = document.getElementById('images');
    const preview = document.getElementById('imagePreview');

    imageInput?.addEventListener('change', function () {
        preview.innerHTML = '';

        Array.from(this.files).forEach(file => {
            const reader = new FileReader();
            reader.onload = function (e) {
                const div = document.createElement('div');
                div.className = 'preview-card';
                div.innerHTML = `<img src="${e.target.result}" alt="preview">`;
                preview.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
    });
</script>
@endpush