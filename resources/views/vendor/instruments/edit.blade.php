@extends('layouts.vendor', ['title' => 'Edit Instrument', 'pageTitle' => 'Edit Instrument'])

@section('content')
<div class="admin-card">
    <form method="POST" action="{{ route('vendor.instruments.update', $instrument) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="admin-form-grid">
            <div class="admin-form-group">
                <label>Category</label>
                <select name="category_id" required>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @selected($instrument->category_id == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="admin-form-group">
                <label>Name</label>
                <input type="text" name="name" value="{{ $instrument->name }}" required>
            </div>

            <div class="admin-form-group">
                <label>Brand</label>
                <input type="text" name="brand" value="{{ $instrument->brand }}">
            </div>

            <div class="admin-form-group">
                <label>Model</label>
                <input type="text" name="model" value="{{ $instrument->model }}">
            </div>
            <div class="admin-form-group">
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
        </div>

        <div class="admin-form-group">
            <label>Description</label>
            <textarea name="description">{{ $instrument->description }}</textarea>
        </div>

        <div class="admin-form-group">
            <label>Quantity</label>
            <input type="number" name="quantity" class="admin-input" min="0" value="{{ old('quantity', $instrument->quantity) }}" required>
        </div>

        <div class="admin-form-grid">
            <div class="admin-form-group">
                <label><input type="checkbox" name="is_for_sale" value="1" @checked($instrument->is_for_sale)> For Sale</label>
            </div>
        </div>

        <div class="admin-form-grid">
            <div class="admin-form-group">
                <label>Sale Price</label>
                <input type="number" step="0.01" name="sale_price" value="{{ $instrument->sale_price }}">
            </div>
        </div>

        <div class="admin-form-group">
            <label>Status</label>
            <select name="status">
                @foreach(['available','rented','sold','maintenance','inactive'] as $s)
                    <option value="{{ $s }}" @selected($instrument->status == $s)>{{ $s }}</option>
                @endforeach
            </select>
        </div>

        <div class="admin-form-group">
            <label>Add More Images</label>
            <input type="file" name="images[]" multiple>
        </div>

        <div class="existing-images modern-image-manager">
            <div class="image-manager__head">
                <div>
                    <h3>Existing Images</h3>
                    <p>Manage current product images without leaving this page.</p>
                </div>
            </div>

            <div id="imageDeleteAlert" class="admin-alert success" style="display:none; margin-top:12px;"></div>

            <div class="preview-grid image-gallery-grid" id="existingImageGrid">
                @forelse($instrument->images as $image)
                    <div class="preview-card preview-card--existing image-card" id="image-card-{{ $image->id }}">
                        <img src="{{ asset('storage/' . $image->path) }}" alt="instrument image">

                        <div class="image-card__overlay">
                            <button
                                type="button"
                                class="preview-remove-btn js-delete-image"
                                data-url="{{ route('vendor.instruments.images.destroy', $image) }}"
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

        <div style="display:flex;gap:12px;">
            <button class="admin-btn primary">Update</button>
            <a href="{{ route('vendor.instruments.index') }}" class="admin-btn secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
@push('scripts')
<script>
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