@extends('layouts.admin')

@php
    $pageTitle = 'Instruments';
@endphp

@section('content')
    <div class="page-actions">
        <a href="{{ route('admin.instruments.create') }}" class="btn btn-primary">Add Instrument</a>
    </div>

    <div class="card">
        <div class="table-toolbar" style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom:16px;">
            <input
                type="text"
                id="instrumentSearch"
                class="form-control search-box"
                placeholder="Search instruments..."
                style="max-width:300px;"
            >

            <select id="sourceFilter" class="form-control" style="max-width:220px;">
                <option value="">All Sources</option>
                <option value="admin">Added by Admin</option>
                <option value="vendor">Added by Vendor</option>
            </select>

            <button type="button" id="resetFilter" class="btn btn-secondary btn-sm">
                Reset
            </button>
        </div>

        <table class="table" id="instrumentTable">
            <thead>
                <tr>
                    <th width="90">ID</th>
                    <th width="100">Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Qty</th>
                    <th>Sale</th>
                    <th>Rent</th>
                    <th>Status</th>
                    <th width="140">Source</th>
                    <th width="230">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($instruments as $instrument)
                    @php
                        $adminId = 1; 

                        $source = ($instrument->vendor_id == $adminId) ? 'admin' : 'vendor';
                    @endphp

                    <tr
                        class="instrument-row"
                        data-name="{{ strtolower($instrument->name) }}"
                        data-category="{{ strtolower($instrument->category->name ?? '-') }}"
                        data-source="{{ $source }}"
                    >
                        <td>{{ $instrument->id }}</td>

                        <td>
                            @if($instrument->images->count())
                                <img src="{{ asset('storage/' . $instrument->images->first()->path) }}" class="thumb" alt="instrument">
                            @else
                                <div class="no-image">No Image</div>
                            @endif
                        </td>

                        <td>{{ $instrument->name }}</td>
                        <td>{{ $instrument->category->name ?? '-' }}</td>
                        <td>{{ $instrument->quantity }}</td>

                        <td>
                            @if($instrument->is_for_sale)
                                ${{ number_format($instrument->sale_price, 2) }}
                            @else
                                -
                            @endif
                        </td>

                        <td>
                            @if($instrument->is_for_rent)
                                ${{ number_format($instrument->rental_price_per_day, 2) }}/day
                            @else
                                -
                            @endif
                        </td>

                        <td>
                            <span class="status-badge status-{{ $instrument->status }}">
                                {{ ucfirst($instrument->status) }}
                            </span>
                        </td>

                        <td>
                            @if($source === 'admin')
                                <span class="status-badge" style="background:#eef2ff;color:#3730a3;">
                                    Admin
                                </span>
                            @else
                                <span class="status-badge" style="background:#ecfdf5;color:#065f46;">
                                    Vendor
                                </span>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('admin.instruments.show', $instrument) }}" class="btn btn-info btn-sm">View</a>
                            <a href="{{ route('admin.instruments.edit', $instrument) }}" class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('admin.instruments.destroy', $instrument) }}"
                                  method="POST"
                                  style="display:inline-block;"
                                  onsubmit="return confirm('Delete this instrument?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr id="emptyRow">
                        <td colspan="10">No instruments found.</td>
                    </tr>
                @endforelse

                <tr id="noMatchRow" style="display:none;">
                    <td colspan="10">No matching instruments found.</td>
                </tr>
            </tbody>
        </table>

        <div class="admin-pagination-wrap">
            {{ $instruments->links('components.admin-pagination') }}
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('instrumentSearch');
            const sourceFilter = document.getElementById('sourceFilter');
            const resetBtn = document.getElementById('resetFilter');
            const rows = Array.from(document.querySelectorAll('.instrument-row'));
            const noMatchRow = document.getElementById('noMatchRow');

            function applyFilters() {
                const q = searchInput.value.trim().toLowerCase();
                const source = sourceFilter.value;

                let visibleCount = 0;

                rows.forEach(row => {
                    const name = row.dataset.name || '';
                    const category = row.dataset.category || '';
                    const rowSource = row.dataset.source || '';

                    const matchesSearch =
                        q === '' ||
                        name.includes(q) ||
                        category.includes(q);

                    const matchesSource =
                        source === '' ||
                        rowSource === source;

                    const visible = matchesSearch && matchesSource;
                    row.style.display = visible ? '' : 'none';

                    if (visible) visibleCount++;
                });

                noMatchRow.style.display = visibleCount === 0 ? '' : 'none';
            }

            searchInput.addEventListener('input', applyFilters);
            sourceFilter.addEventListener('change', applyFilters);

            resetBtn.addEventListener('click', function () {
                searchInput.value = '';
                sourceFilter.value = '';
                applyFilters();
            });

            applyFilters();
        });
    </script>
@endsection