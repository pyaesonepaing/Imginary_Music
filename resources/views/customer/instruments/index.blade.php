@extends('layouts.store', ['title' => 'Shop Gear'])

@section('content')
<div class="container">
  <div class="panel layout">

    {{-- LEFT FILTERS (like Reverb listing filters) --}}
    <form class="filters" method="GET" action="{{ route('instruments.index') }}">
      <h3>Filters</h3>

      <div class="field">
        <label>Search</label>
        <input name="q" value="{{ request('q') }}" placeholder="e.g. Fender, Yamaha..." />
      </div>

      <div class="field">
        <label>Category</label>
        <select name="category_id">
          <option value="">All</option>
          @foreach($categories as $c)
            <option value="{{ $c->id }}" @selected(request('category_id')==$c->id)>{{ $c->name }}</option>
          @endforeach
        </select>
      </div>

      <div class="field">
        <label>Type</label>
        <select name="type">
          <option value="">Rent + Sale</option>
          <option value="rent" @selected(request('type')=='rent')>Rent</option>
          <option value="sale" @selected(request('type')=='sale')>Sale</option>
        </select>
      </div>

      <div class="field">
        <label>Price range</label>
        <div class="row">
          <input name="min_price" value="{{ request('min_price') }}" placeholder="Min" />
          <input name="max_price" value="{{ request('max_price') }}" placeholder="Max" />
        </div>
      </div>

      <button style="width:100%;margin-top:8px;background:var(--text);color:#fff;border:0;border-radius:12px;padding:10px;cursor:pointer">
        Apply
      </button>

      <a href="{{ route('instruments.index') }}" style="display:block;text-align:center;margin-top:10px;color:var(--muted)">
        Reset
      </a>
    </form>

    {{-- RESULTS GRID --}}
    <div>
      <div class="grid">
        @forelse($instruments as $i)
          @php
            $img = $i->images->first()?->path;

            $inWishlist = false;
            if(auth()->check()){
              // Efficient if you load wishlist ids in controller (recommended),
              // but this works too.
              $inWishlist = auth()->user()->wishlist()->where('instrument_id', $i->id)->exists();
            }
          @endphp

          <div class="card card--wrap">

            {{-- Heart button --}}
            <div class="card__topActions">
              @auth
                @if($inWishlist)
                  <form method="POST" action="{{ route('customer.wishlist.destroy', $i) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="wishBtn wishBtn--active" title="Remove from wishlist"
                      onclick="event.stopPropagation();">
                      ♥
                    </button>
                  </form>
                @else
                  <form method="POST" action="{{ route('customer.wishlist.store', $i) }}">
                    @csrf
                    <button type="submit" class="wishBtn" title="Add to wishlist"
                      onclick="event.stopPropagation();">
                      ♡
                    </button>
                  </form>
                @endif
              @else
                <a href="{{ route('login') }}" class="wishBtn" title="Login to save" onclick="event.stopPropagation();">
                  ♡
                </a>
              @endauth
            </div>

            {{-- Clickable image --}}
            <a class="img" href="{{ route('instruments.show', $i) }}">
              @if($img)
                <img src="{{ asset('storage/'.$img) }}" alt="">
              @endif
            </a>

            <div class="body">
              <a class="nameLink" href="{{ route('instruments.show', $i) }}">
                <div class="name">{{ $i->name }}</div>
              </a>

              <div class="meta">
                <span>{{ $i->category?->name }}</span>
                <span>{{ ucfirst($i->status) }}</span>
              </div>

              <div class="price">
                @if($i->is_for_sale)
                  ${{ number_format($i->sale_price, 2) }}
                @else
                  Rent: ${{ number_format($i->rental_price_per_day, 2) }}/day
                @endif
              </div>

              <div class="card__actions">
                <a class="btn-mini" href="{{ route('instruments.show', $i) }}">View</a>

                @if($i->is_for_rent)
                  <a class="btn-mini btn-mini--soft" href="{{ route('customer.rentals.create', $i) }}">Rent</a>
                @endif
              </div>
            </div>
          </div>

        @empty
          <div style="padding:14px;color:var(--muted)">No instruments found.</div>
        @endforelse
      </div>

      <div class="container" style="padding:0 14px 14px">
        {{ $instruments->links() }}
      </div>
    </div>

  </div>
</div>
@endsection