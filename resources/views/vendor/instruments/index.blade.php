@extends('layouts.vendor', ['title' => 'My Instruments', 'pageTitle' => 'My Instruments'])

@section('content')
<div class="admin-card">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;margin-bottom:18px;">
        <div>
            <h2 style="font-size:20px;font-weight:800;">My Instruments</h2>
            <p style="color:#6b7280;font-size:14px;margin-top:4px;">Search and filter instruments on this page instantly.</p>
        </div>

        <a href="{{ route('vendor.instruments.create') }}" class="admin-btn primary">+ New Instrument</a>
    </div>

    {{-- Frontend filters --}}
    <div class="vendor-filter-bar" style="display:grid;grid-template-columns:2fr 1fr 1fr 1fr auto;gap:12px;margin-bottom:18px;">
        <input
            type="text"
            id="instrumentSearch"
            class="admin-input"
            placeholder="Search by name or category..."
        >

        <select id="statusFilter" class="admin-input">
            <option value="">All Status</option>
            <option value="available">Available</option>
            <option value="inactive">Inactive</option>
            <option value="sold">Sold</option>
            <option value="rented">Rented</option>
            <option value="maintenance">Maintenance</option>
        </select>

        <select id="saleFilter" class="admin-input">
            <option value="">Sale Type</option>
            <option value="sale">For Sale</option>
            <option value="rent">For Rent</option>
            <option value="both">Sale + Rent</option>
            <option value="none">None</option>
        </select>

        <select id="stockFilter" class="admin-input">
            <option value="">All Stock</option>
            <option value="in">In Stock</option>
            <option value="out">Out of Stock</option>
            <option value="low">Low Stock (1-3)</option>
        </select>

        <button type="button" id="resetFilters" class="admin-btn secondary">Reset</button>
    </div>

    <div style="margin-bottom:12px;color:#6b7280;font-size:14px;">
        Showing <span id="visibleCount">{{ $instruments->count() }}</span> of <span id="totalCount">{{ $instruments->count() }}</span> instruments on this page
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table" id="instrumentTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Qty</th>
                    <th>Status</th>
                    <th>Sale Price</th>
                    <th>Rent Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($instruments as $instrument)
                    <tr
                        class="instrument-row"
                        data-name="{{ strtolower($instrument->name) }}"
                        data-category="{{ strtolower($instrument->category?->name ?? '') }}"
                        data-status="{{ strtolower($instrument->status) }}"
                        data-qty="{{ $instrument->quantity }}"
                        data-sale="{{ $instrument->is_for_sale ? '1' : '0' }}"
                        data-rent="{{ $instrument->is_for_rent ? '1' : '0' }}"
                    >
                        <td>#{{ $instrument->id }}</td>
                        <td>{{ $instrument->name }}</td>
                        <td>{{ $instrument->category?->name }}</td>
                        <td>{{ $instrument->quantity }}</td>
                        <td>{{ ucfirst($instrument->status) }}</td>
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
                            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                                <a href="{{ route('vendor.instruments.show', $instrument) }}" class="admin-btn secondary">View</a>
                                <a href="{{ route('vendor.instruments.edit', $instrument) }}" class="admin-btn secondary">Edit</a>

                                <form method="POST" action="{{ route('vendor.instruments.destroy', $instrument) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="admin-btn danger" onclick="return confirm('Delete this instrument?')">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr id="emptyRow">
                        <td colspan="8">No instruments found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:18px;">
        {{ $instruments->links() }}
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('instrumentSearch');
    const statusFilter = document.getElementById('statusFilter');
    const saleFilter = document.getElementById('saleFilter');
    const stockFilter = document.getElementById('stockFilter');
    const resetBtn = document.getElementById('resetFilters');

    const rows = Array.from(document.querySelectorAll('.instrument-row'));
    const noMatchRow = document.getElementById('noMatchRow');
    const visibleCount = document.getElementById('visibleCount');
    const totalCount = document.getElementById('totalCount');

    totalCount.textContent = rows.length;

    function filterRows() {
        const q = searchInput.value.trim().toLowerCase();
        const status = statusFilter.value;
        const saleType = saleFilter.value;
        const stock = stockFilter.value;

        const hasSearch = q !== '';
        const hasOtherFilters = status !== '' || saleType !== '' || stock !== '';

        let shown = 0;

        rows.forEach(row => {
            const name = row.dataset.name || '';
            const category = row.dataset.category || '';
            const rowStatus = row.dataset.status || '';
            const qty = parseInt(row.dataset.qty || '0', 10);
            const isSale = row.dataset.sale === '1';
            const isRent = row.dataset.rent === '1';

            let matchesSearch = true;
            if (hasSearch) {
                matchesSearch =
                    name.includes(q) ||
                    category.includes(q);
            }

            let matchesStatus = true;
            if (status) {
                matchesStatus = rowStatus === status;
            }

            let matchesSaleType = true;
            if (saleType === 'sale') matchesSaleType = isSale && !isRent;
            if (saleType === 'rent') matchesSaleType = isRent && !isSale;
            if (saleType === 'both') matchesSaleType = isSale && isRent;
            if (saleType === 'none') matchesSaleType = !isSale && !isRent;

            let matchesStock = true;
            if (stock === 'in') matchesStock = qty > 0;
            if (stock === 'out') matchesStock = qty === 0;
            if (stock === 'low') matchesStock = qty >= 1 && qty <= 3;

            const visible = matchesSearch && matchesStatus && matchesSaleType && matchesStock;

            row.style.display = visible ? '' : 'none';

            if (visible) shown++;
        });

        visibleCount.textContent = shown;

        // show "no instruments found" only when user searched/filtered and got 0 results
        if ((hasSearch || hasOtherFilters) && shown === 0) {
            noMatchRow.style.display = '';
        } else {
            noMatchRow.style.display = 'none';
        }
    }

    searchInput.addEventListener('input', filterRows);
    statusFilter.addEventListener('change', filterRows);
    saleFilter.addEventListener('change', filterRows);
    stockFilter.addEventListener('change', filterRows);

    resetBtn.addEventListener('click', function () {
        searchInput.value = '';
        statusFilter.value = '';
        saleFilter.value = '';
        stockFilter.value = '';
        filterRows();
    });

    filterRows();
});
</script>
@endsection