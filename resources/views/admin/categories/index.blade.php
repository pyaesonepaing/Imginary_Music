@extends('layouts.admin', ['title' => 'Categories', 'pageTitle' => 'Categories'])

@section('content')
<div class="admin-page-head">
    <div>
        <h2 class="admin-page-title">Categories</h2>
        <p class="admin-page-subtitle">Manage parent and sub categories for instruments.</p>
    </div>

    <div class="admin-page-actions">
        <a href="{{ route('admin.categories.create') }}" class="admin-btn primary">Add Category</a>
    </div>
</div>

<div class="admin-card">
    <div class="admin-card-header">
        <div>
            <h3 class="section-title">Category List</h3>
            <p class="admin-section-subtitle">All categories currently available in the platform.</p>
        </div>
    </div>

    @if($categories->count())
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th width="90">ID</th>
                        <th>Name</th>
                        <th width="180">Created At</th>
                        <th width="240">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                        <tr>
                            <td>
                                <span class="table-id">#{{ $category->id }}</span>
                            </td>

                            <td>
                                <div class="table-primary">{{ $category->name }}</div>
                            </td>

                            <td>
                                <span class="table-muted">{{ $category->created_at->format('Y-m-d') }}</span>
                            </td>

                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('admin.categories.show', $category) }}" class="admin-btn secondary sm">View</a>
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="admin-btn warning sm">Edit</a>

                                    <form action="{{ route('admin.categories.destroy', $category) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this category?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-btn danger sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="admin-pagination-wrap">
            {{ $categories->links('components.admin-pagination') }}
        </div>
    @else
        <div class="admin-empty-state">
            <div class="admin-empty-icon">📂</div>
            <h3>No categories found</h3>
            <p>Start by creating your first category to organize instruments better.</p>
            <a href="{{ route('admin.categories.create') }}" class="admin-btn primary">Add Category</a>
        </div>
    @endif
</div>
@endsection