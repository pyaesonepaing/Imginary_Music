@extends('layouts.admin')

@php
    $pageTitle = 'Edit Instrument';
@endphp

@section('content')
    <div class="card">
        <form action="{{ route('admin.instruments.update', $instrument) }}" method="POST" enctype="multipart/form-data" class="instrument-form">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group">
                    <label for="name">Instrument Name</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $instrument->name) }}">
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                @php
                    $selectedCategory = $instrument->category;
                    $selectedParentId = $selectedCategory && $selectedCategory->parent_id
                        ? $selectedCategory->parent_id
                        : $selectedCategory?->id;

                    $selectedChildId = $selectedCategory && $selectedCategory->parent_id
                        ? $selectedCategory->id
                        : '';
                @endphp

                <div class="form-group">
                    <label for="parent_category_id">Main Category</label>
                    <select id="parent_category_id" class="form-control">
                        <option value="">Select Main Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('parent_category_id', $selectedParentId) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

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
                    <input type="text" name="brand" id="brand" class="form-control" value="{{ old('brand', $instrument->brand) }}">
                </div>

                <div class="form-group">
                    <label for="model">Model</label>
                    <input type="text" name="model" id="model" class="form-control" value="{{ old('model', $instrument->model) }}">
                </div>

                <div class="form-group">
                    <label>Colors</label>
                    <input
                        type="text"
                        name="colors"
                        class="admin-input"
                        value="{{ old('colors', $instrument->colors ?? '') }}"
                        placeholder="e.g. Black, White, Red"
                    >
                    <small class="text-muted">Separate multiple colors with commas.</small>
                </div>

                <div class="form-group full-width">
                    <label for="description">Description</label>
                    <textarea name="description" id="description" rows="4" class="form-control">{{ old('description', $instrument->description) }}</textarea>
                </div>

                <div class="admin-form-group">
                    <label>Quantity</label>
                    <input type="number" name="quantity" class="admin-input" min="0" value="{{ old('quantity', $instrument->quantity) }}" required>
                </div>

                <div class="form-group">
                    <label for="sale_price">Sale Price</label>
                    <input type="number" step="0.01" name="sale_price" id="sale_price" class="form-control" value="{{ old('sale_price', $instrument->sale_price) }}">
                </div>

                <div class="form-group">
                    <label for="rental_price_per_day">Rental Price / Day</label>
                    <input type="number" step="0.01" name="rental_price_per_day" id="rental_price_per_day" class="form-control" value="{{ old('rental_price_per_day', $instrument->rental_price_per_day) }}">
                </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    <select name="status" id="status" class="form-control">
                        @foreach(['available', 'rented', 'sold', 'maintenance', 'inactive'] as $status)
                            <option value="{{ $status }}" @selected(old('status', $instrument->status) == $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="images">Add More Images</label>
                    <input type="file" name="images[]" id="images" class="form-control" multiple>
                </div>

                <div class="form-group full-width">
                    <label class="checkbox-inline">
                        <input type="checkbox" name="is_for_sale" value="1" @checked(old('is_for_sale', $instrument->is_for_sale))>
                        For Sale
                    </label>

                    <label class="checkbox-inline">
                        <input type="checkbox" name="is_for_rent" value="1" @checked(old('is_for_rent', $instrument->is_for_rent))>
                        For Rent
                    </label>
                </div>
            </div>

            <div class="existing-images modern-image-manager">
                <div class="image-manager__head">
                    <div>
                        <h3>Existing Images</h3>
                        <p>Manage current instrument images. Delete any image without leaving this page.</p>
                    </div>
                </div>

                @if(session('success'))
                    <div class="admin-alert success" style="margin-top:12px;">{{ session('success') }}</div>
                @endif

                <div id="imageDeleteAlert" class="admin-alert success" style="display:none; margin-top:12px;"></div>

                <div class="preview-grid image-gallery-grid" id="existingImageGrid">
                    @forelse($instrument->images as $image)
                        <div class="preview-card preview-card--existing image-card" id="image-card-{{ $image->id }}">
                            <img src="{{ asset('storage/' . $image->path) }}" alt="instrument image">

                            <div class="image-card__overlay">
                                <button
                                    type="button"
                                    class="preview-remove-btn js-delete-image"
                                    data-url="{{ route('admin.instruments.images.destroy', $image) }}"
                                    data-id="{{ $image->id }}"
                                >
                                    Delete
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="empty-image-box" id="emptyImageBox">
                            <p>No images uploaded.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div id="imagePreview" class="preview-grid"></div>

            <div class="form-actions">
                <button type="submit" class="btn btn-warning">Update Instrument</button>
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
    const selectedChildId = "{{ old('category_id', $selectedChildId) }}";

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

    const deleteButtons = document.querySelectorAll('.js-delete-image');
    const imageDeleteAlert = document.getElementById('imageDeleteAlert');
    const existingImageGrid = document.getElementById('existingImageGrid');

    function showDeleteAlert(message) {
        imageDeleteAlert.textContent = message;
        imageDeleteAlert.style.display = 'block';

        setTimeout(() => {
            imageDeleteAlert.style.display = 'none';
        }, 2500);
    }

    deleteButtons.forEach(button => {
        button.addEventListener('click', async function () {
            const url = this.dataset.url;
            const id = this.dataset.id;

            if (!confirm('Remove this image?')) return;

            this.disabled = true;
            this.textContent = 'Deleting...';

            try {
                const response = await fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                });

                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(result.message || 'Failed to delete image.');
                }

                const card = document.getElementById(`image-card-${id}`);
                if (card) {
                    card.remove();
                }

                const remainingCards = existingImageGrid.querySelectorAll('.image-card');
                if (remainingCards.length === 0) {
                    existingImageGrid.innerHTML = `
                        <div class="empty-image-box" id="emptyImageBox">
                            <p>No images uploaded.</p>
                        </div>
                    `;
                }

                showDeleteAlert(result.message || 'Image removed successfully.');
            } catch (error) {
                alert(error.message || 'Something went wrong while deleting the image.');
                this.disabled = false;
                this.textContent = 'Delete';
            }
        });
    });
</script>
@endpush