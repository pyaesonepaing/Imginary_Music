    <!doctype html>
    <html lang="en">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Cache-Control" content="no-store" />
    <title>{{ $title ?? 'Imaginary Music' }}</title>
    <link rel="stylesheet" href="{{ asset('assets/css/store.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/img/logo.png') }}">
    </head>
    <body>

    <header class="rv-header">
    {{-- TOP ROW --}}
    <div class="rv-top">
        <div class="rv-container rv-top__inner">
        <a class="rv-logo" href="{{ route('home') }}">Imaginary<span>Music</span></a>

        <form class="rv-search rv-search--modern" action="{{ route('instruments.index') }}" method="GET">
          <div class="rv-search__icon">
              <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true">
                  <path d="M10 18a8 8 0 1 1 0-16 8 8 0 0 1 0 16Zm11 3-6-6"
                      fill="none" stroke="currentColor" stroke-width="2"
                      stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
          </div>

          <input
              type="text"
              name="q"
              value="{{ request('q') }}"
              placeholder="Search instruments, brands, models..."
              autocomplete="off"
          />

          <button type="submit" class="rv-search__btn" aria-label="Search">
              Search
          </button>
      </form>

        <div class="rv-actions">

            @auth
            <a class="rv-icon" href="{{ route('customer.wishlist.index') }}" title="Favorites">
                ♥ <span>Favorites</span>
            </a>
            @php
                $cartCount = count(session('cart', []));
            @endphp

            <a class="rv-icon rv-cart" href="{{ route('cart.index') }}" title="Cart">
                🛒 
                <span>Cart</span>

                @if($cartCount > 0)
                    <span class="rv-cart__badge">{{ $cartCount }}</span>
                @endif
            </a>

            @php
                $u = auth()->user();

                if ($u->hasRole('admin')) {
                    $dashboardRoute = route('admin.dashboard');
                } elseif ($u->hasRole('vendor')) {
                    $dashboardRoute = route('vendor.dashboard');
                } else {
                    $dashboardRoute = route('home');
                }
            @endphp

            @php 
                $points = optional(auth()->user()->loyaltyAccount)->balance_points ?? 0;
            @endphp

            <a href="{{ route('customer.loyalty.index') }}" class="rv-loyalty" title="Loyalty Points">
                ⭐ <span>{{ $points }}</span>
            </a>
            <div class="rv-user" id="rvUser">
                <button type="button" class="rv-user__btn" id="rvUserBtn" aria-label="Account menu">
                @if($u->profile_image)
                    <img class="rv-user__img" src="{{ asset('storage/'.$u->profile_image) }}" alt="Profile">
                @else
                    <div class="rv-user__img rv-user__placeholder">
                    {{ strtoupper(substr($u->first_name ?? 'U', 0, 1)) }}
                    </div>
                @endif

                <span class="rv-user__name">{{ $u->first_name }} {{ $u->last_name }}</span>
                <span class="rv-user__caret">▾</span>
                </button>

                <div class="rv-user__menu" id="rvUserMenu" hidden>
                <a href="{{ $dashboardRoute }}">Dashboard</a>
                <a href="{{ route('profile.edit') }}">My Profile</a>
                <a href="{{ route('customer.orders.index') }}">My Orders</a>
                <a href="{{ route('customer.rentals.index') }}">My Rentals</a>
                <a href="{{ route('customer.requests.index') }}">My Requests</a>
                <div class="rv-user__line"></div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rv-user__logout">Log Out</button>
                </form>
                </div>
            </div>
            @else
            <a class="rv-link" href="{{ route('register') }}">Sign Up</a>
            <a class="rv-link" href="{{ route('login') }}">Log In</a>
            @endauth
        </div>
        </div>
    </div>

    {{-- SECOND ROW (CATEGORY NAV) --}}
    <div class="rv-sub">
  <div class="rv-container rv-sub__inner">


    {{-- 

    @auth
  @php
      if (auth()->user()->hasRole('admin')) {
          $topDashboardRoute = route('admin.dashboard');
      } elseif (auth()->user()->hasRole('vendor')) {
          $topDashboardRoute = route('vendor.dashboard');
      } else {
          $topDashboardRoute = route('home');
      }
  @endphp

  <a class="rv-sub__link rv-sub__link--bold" href="{{ $topDashboardRoute }}">Dashboard</a>
@else
  <a class="rv-sub__link rv-sub__link--bold" href="{{ route('home') }}">Home</a>
@endauth
    
    --}}

    @auth
      <a class="rv-sub__link rv-sub__link--bold" href="{{ route('dashboard') }}">Dashboard</a>
    @else
      <a class="rv-sub__link rv-sub__link--bold" href="{{ route('home') }}">Home</a>
    @endauth

    <a class="rv-sub__link" href="{{ route('shops.index') }}">Shops</a>

    <a class="rv-sub__link rv-sub__link--bold" href="{{ route('instruments.index') }}">
      All Instruments
    </a>

    @php
      $roots = ($rootCategories ?? collect());
      $topCats = $roots->take(7);
      $moreCats = $roots->slice(7);
    @endphp

    {{-- Main categories (Reverb-style links) --}}
    @foreach($topCats as $cat)
      <div class="rv-navItem">
        <a class="rv-sub__link"
           href="{{ route('instruments.index', ['category_id' => $cat->id]) }}">
          {{ $cat->name }}
        </a>

        @if($cat->children->count())
          <div class="rv-navPanel">
            <div class="rv-navPanel__head">
              <div class="rv-navPanel__title">{{ $cat->name }}</div>
              <a class="rv-navPanel__all"
                 href="{{ route('instruments.index', ['category_id' => $cat->id]) }}">
                Shop All
              </a>
            </div>

            <div class="rv-navPanel__grid">
              @foreach($cat->children as $child)
                <a class="rv-navPanel__link"
                   href="{{ route('instruments.index', ['category_id' => $child->id]) }}">
                  {{ $child->name }}
                </a>
              @endforeach
            </div>
          </div>
        @endif
      </div>
    @endforeach

    {{-- More Categories (like Reverb) --}}
    @if($moreCats->count())
      <div class="rv-navItem rv-navItem--more">
        <button class="rv-sub__link rv-moreBtn" type="button">
          More Categories <span class="rv-caret">▾</span>
        </button>

        <div class="rv-navPanel rv-navPanel--more">
          <div class="rv-navPanel__head">
            <div class="rv-navPanel__title">More Categories</div>
          </div>

          <div class="rv-navPanel__grid rv-navPanel__grid--more">
            @foreach($moreCats as $c)
              <a class="rv-navPanel__link"
                 href="{{ route('instruments.index', ['category_id' => $c->id]) }}">
                {{ $c->name }}
              </a>
            @endforeach
          </div>
        </div>
      </div>
    @endif

    <div class="rv-spacer"></div>

    <a class="rv-sub__link" href="{{ route('brands.index') }}">Brands</a>
<a class="rv-sub__link" href="{{ route('news.index') }}">News</a>
<a class="rv-sub__link" href="{{ route('explore.index') }}">Explore</a>
@if(auth()->check() && !auth()->user()->hasRole('admin') && !auth()->user()->hasRole('vendor'))
    <a class="rv-sub__link" href="{{ route('vendor.apply.create') }}">Become a Seller</a>
@endif
    <a class="rv-sub__link" href="{{ route('customer.contact.create') }}">Contact Us</a>
  </div>
</div>



    {{-- DROPDOWN --}}
    <div class="rv-dropdown" id="rvDropdown" hidden>
        <div class="rv-container rv-dropdown__grid">
        @foreach(($allCategories ?? []) as $c)
            <a class="rv-dropdown__item"
            href="{{ route('instruments.index', ['category_id' => $c->id]) }}">
            {{ $c->name }}
            </a>
        @endforeach
        </div>
    </div>
    </header>

    <main class="rv-main">
    @yield('content')
    </main>

    <footer class="rv-foot">
    <div class="rv-container rv-foot__top">

        <div class="rv-foot__cols">
        <div class="rv-foot__col">
            <h4>Shop Gear</h4>
            <a href="{{ route('instruments.index') }}">Categories</a>
            <a href="{{ route('instruments.index') }}">Brands</a>
            <a href="{{ route('instruments.index', ['type'=>'sale']) }}">Deals and Steals</a>
            <a href="{{ route('instruments.index') }}">Price Drops</a>
            <a href="{{ route('instruments.index') }}">New and Popular</a>
        </div>

        <div class="rv-foot__col">
            <h4>Sell on Imaginary</h4>
            <a href="{{ route('vendor.dashboard') }}">Seller Hub</a>
            <a href="#">Payments FAQ</a>

            <h4 class="mt">Resources</h4>
            <a href="#">News</a>
            <a href="#">Price Guide</a>
            <a href="#">Buying Guides</a>
        </div>

        <div class="rv-foot__col">
            <h4>Help &amp; Tools</h4>
            <a href="{{ route('customer.contact.create') }}">Help Center</a>
            <a href="{{ route('customer.contact.create') }}">Contact Support</a>
            <a href="#">Protection</a>
            <a href="#">Mobile Apps</a>
            <a href="#">Integrations &amp; API</a>
            <a href="#">Affiliate Program</a>
            <a href="#">Accessibility</a>
            <a href="#">Cookie Settings</a>
        </div>

        <div class="rv-foot__col">
            <h4>Company</h4>
            <a class="rv-sub__link" href="{{ route('about') }}">About</a>
            <a class="rv-sub__link" href="{{ route('faq') }}">FAQ</a>
            <a class="rv-sub__link" href="{{ route('help') }}">Help Center</a>
            <a class="rv-sub__link" href="{{ route('contact') }}">Contact</a>
        </div>
        </div>

        <div class="rv-foot__newsletter">
        <h3>Get the Best of Imaginary Music in Your Inbox</h3>

        <form class="rv-news" action="#">
            {{-- you can wire this later --}}
            <input type="email" placeholder="Your Email" required>
            <button type="submit">Subscribe</button>
        </form>

        <p class="rv-foot__fine">
            By clicking Subscribe, you agree to receive exclusive offers &amp; promotions, news &amp; reviews,
            and personalized tips for buying and selling on Imaginary Music.
        </p>
        </div>

    </div>

    <div class="rv-foot__bottom">
        <div class="rv-container rv-foot__bottom-inner">

        <div class="rv-foot__left">
            <div class="rv-pills">
            <button type="button" class="rv-pill">🌐 Myanmar</button>
            <button type="button" class="rv-pill">English</button>
            <button type="button" class="rv-pill">$ USD</button>
            </div>

            <div class="rv-legal">
            © {{ date('Y') }} ImaginaryMusic.com
            <a href="#">Terms &amp; Policies</a>
            <a href="#">Privacy Policy</a>
            </div>
        </div>

        <div class="rv-foot__mid">
            <div class="rv-gives">
            <div class="rv-gives__icon">♪</div>
            <div>
                <div class="rv-gives__title">Imaginary Gives</div>
                <div class="rv-gives__text">
                Your purchases help youth music programs get the gear they need to make music.
                </div>
            </div>
            </div>
        </div>

        <div class="rv-foot__right">
            <div class="rv-social">
            <a href="#" aria-label="Instagram">◎</a>
            <a href="#" aria-label="Facebook">f</a>
            <a href="#" aria-label="Pinterest">p</a>
            <a href="#" aria-label="X">x</a>
            <a href="#" aria-label="TikTok">♪</a>
            <a href="#" aria-label="YouTube">▶</a>
            </div>

            <a class="rv-app" href="#">
            Ⓡ Download the Imaginary App
            </a>
        </div>

        </div>
    </div>

    <a class="rv-help" href="{{ route('customer.contact.create') }}">
        💬 Need help?
    </a>
    </footer>


    <script src="{{ asset('assets/js/store.js') }}"></script>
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
    </body>
    </html>
