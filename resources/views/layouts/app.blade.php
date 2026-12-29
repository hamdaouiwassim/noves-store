<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', __('store.site_title'))</title>
  <meta name="description" content="{{ __('store.hero_desc') }}" />
  <link rel="stylesheet" href="{{ asset('css/fonts.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/theme.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/components.css') }}" />
</head>
<body>
  <div class="announcement-bar">
    {{ $storeSettings['announcement_text'] }}
  </div>

  @php
    $sessionCart = session('cart', []);
    $cartCount = array_sum($sessionCart);
  @endphp

  <header class="site-header">
    <div id="scroll-progress" class="scroll-progress" aria-hidden="true"></div>
    <div class="container header-inner">
      <a href="{{ route('store.index') }}" class="brand" aria-label="Noves Store">
        <svg class="brand-logo" viewBox="0 0 320 110" fill="none" role="img" aria-label="NOVES Store">
          <path d="M12 64V18h12.5l22.5 29.5V18h11.5v46H46.5L23.5 34V64H12Z" fill="#78d624"/>
          <g stroke="#cbd5e1" stroke-width="3.2" stroke-linecap="round">
            <path d="M98 14c15 0 26 10.5 26 26.5 0 11.5-4.5 21.5-12 29"/>
            <path d="M74 52c-2-5-2.5-10.5-2.5-14C71.5 24 83 14 98 14"/>
            <path d="M98 21.5c10.5 0 18.5 7.5 18.5 19 0 9.5-3.8 18-10.2 24.5"/>
            <path d="M80 57.5c-1.5-4.5-2-9.5-2-17 0-10.5 8.2-19 20-19"/>
            <path d="M98 29c6.5 0 11.5 5 11.5 11.5 0 7.5-3 14.5-8.5 20.5"/>
            <path d="M85.5 63.5c-1-3.5-1.5-8-1.5-13 0-7.5 5.8-13.5 14-13.5"/>
            <path d="M98 36.5c3 0 5.2 2.2 5.2 5.5 0 5.5-2 11.5-6.5 17"/>
            <path d="M91.5 67.5c0-4.5 0.5-9.5 1.8-14"/>
            <path d="M97 53c-0.8 4-2.2 8.5-4.5 12.5"/>
            <path d="M113.5 63c4.2-5 7-12 7-21.5"/>
            <path d="M76.5 62.5c2.2 3.5 5.2 6.5 9 8.5"/>
          </g>
          <path d="M132 18h13l14 33.5L173 18h12.5l-20 46h-13.5L132 18Z" fill="#78d624"/>
          <path d="M190 64V18h37v10h-25v8h22v9.5h-22v8.5h26v10H190Z" fill="#78d624"/>
          <path d="M234 59l4.5-9.5c4.5 3.2 10.5 5 16.5 5 5.5 0 8.5-1.8 8.5-4.6 0-3.2-4-4.2-11-5.8-9.5-2.1-16.5-5.2-16.5-13.8 0-8.2 7.2-13.5 18-13.5 7 0 13.5 1.8 18 4.8l-4 9.5c-4.2-2.6-9.2-4-14-4-5 0-7.5 1.6-7.5 4.2 0 3 3.5 4 10.5 5.5 9.8 2.2 17 5.2 17 14 0 8.5-7.2 14.2-19 14.2-8.2 0-15.8-2.2-21-5Z" fill="#78d624"/>
          <text x="274" y="90" text-anchor="end" font-family="Inter, sans-serif" font-size="24" font-weight="800" letter-spacing="0.5" fill="#f8fafc">Store</text>
        </svg>
      </a>

      <nav class="nav-links" aria-label="Main navigation">
        <a href="{{ route('store.index') }}#catalog">{{ __('store.nav_products') }}</a>
        <a href="{{ route('store.index') }}#solutions">{{ __('store.nav_solutions') }}</a>
        <a href="{{ route('store.index') }}#estimator">{{ __('store.nav_estimator') }}</a>
        <a href="{{ route('cart.index') }}">{{ __('store.nav_cart') }}</a>
      </nav>

      <div class="header-actions">
        <form method="POST" action="{{ route('locale.switch') }}" style="margin: 0;">
          @csrf
          <select name="locale" class="lang-select" onchange="this.form.submit()" aria-label="Language / اللغة">
            <option value="ar" @selected(app()->getLocale() === 'ar')>العربية</option>
            <option value="fr" @selected(app()->getLocale() === 'fr')>Français</option>
          </select>
        </form>

        <button type="button" id="theme-toggle" class="btn btn-ghost btn-icon" aria-label="Toggle theme" title="Theme">
          <svg id="theme-icon-sun" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;" aria-hidden="true">
            <circle cx="12" cy="12" r="4" />
            <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" />
          </svg>
          <svg id="theme-icon-moon" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
          </svg>
        </button>

        <a href="{{ route('cart.index') }}" class="btn btn-secondary cart-trigger" aria-label="{{ __('store.cart_label') }}">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="9" cy="21" r="1" />
            <circle cx="20" cy="21" r="1" />
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
          </svg>
          <span class="cart-label">{{ __('store.cart_label') }}</span>
          <span class="cart-badge">{{ $cartCount }}</span>
        </a>

        <button type="button" id="mobile-menu-btn" class="btn btn-ghost btn-icon mobile-menu-btn" aria-label="Menu" aria-expanded="false" aria-controls="mobile-nav">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <line x1="3" y1="6" x2="21" y2="6" />
            <line x1="3" y1="12" x2="21" y2="12" />
            <line x1="3" y1="18" x2="21" y2="18" />
          </svg>
        </button>
      </div>
    </div>

    <nav id="mobile-nav" class="mobile-nav" aria-label="Mobile navigation" hidden>
      <a href="{{ route('store.index') }}#catalog">{{ __('store.nav_products') }}</a>
      <a href="{{ route('store.index') }}#solutions">{{ __('store.nav_solutions') }}</a>
      <a href="{{ route('store.index') }}#estimator">{{ __('store.nav_estimator') }}</a>
      <a href="{{ route('cart.index') }}">{{ __('store.nav_cart') }}</a>
    </nav>
  </header>

  <main>
    @yield('content')
  </main>

  <footer id="support" class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <h4>{{ $storeSettings['store_name'] }}</h4>
          <p style="font-size: 0.875rem; margin: 0; color: #94a3b8;">
            {{ __('store.hero_desc') }}
          </p>
        </div>
        <div>
          <h4>{{ __('store.sections') }}</h4>
          <ul class="footer-links">
            <li><a href="{{ route('store.index', ['category' => 'photovoltaique']) }}#catalog">{{ __('store.hero_c1') }}</a></li>
            <li><a href="{{ route('store.index', ['category' => 'alarme']) }}#catalog">{{ __('store.hero_c2') }}</a></li>
            <li><a href="{{ route('store.index', ['category' => 'domotique']) }}#catalog">{{ __('store.hero_c3') }}</a></li>
            <li><a href="{{ route('store.index', ['category' => 'reseau']) }}#catalog">{{ __('store.hero_c4') }}</a></li>
          </ul>
        </div>
        <div>
          <h4>{{ __('store.eng_support') }}</h4>
          <ul class="footer-links">
            <li><a href="{{ route('store.index') }}#estimator">{{ __('store.nav_estimator') }}</a></li>
            <li><a href="{{ route('cart.index') }}">{{ __('store.nav_cart') }}</a></li>
            <li><a href="{{ route('admin.dashboard') }}">{{ __('store.admin_panel') }}</a></li>
          </ul>
        </div>
        <div>
          <h4>{{ __('store.contact_us') }}</h4>
          <ul class="footer-links">
            @if($storeSettings['website_url'])<li><bdi dir="ltr" style="unicode-bidi: isolate; direction: ltr; display: inline-block;">{{ $storeSettings['website_url'] }}</bdi></li>@endif
            <li><a href="mailto:{{ $storeSettings['email'] }}"><bdi dir="ltr" style="unicode-bidi: isolate; direction: ltr; display: inline-block;">{{ $storeSettings['email'] }}</bdi></a></li>
            <li><a href="tel:{{ preg_replace('/\s+/', '', $storeSettings['phone']) }}"><bdi dir="ltr" style="unicode-bidi: isolate; direction: ltr; display: inline-block;">{{ $storeSettings['phone'] }}</bdi></a></li>
            @if($storeSettings['whatsapp'])<li>WhatsApp: <bdi dir="ltr" style="unicode-bidi: isolate; direction: ltr; display: inline-block;">{{ $storeSettings['whatsapp'] }}</bdi></li>@endif
            <li>{{ $storeSettings['address'] }}</li>
            @if($storeSettings['working_hours'])<li>{{ $storeSettings['working_hours'] }}</li>@endif
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <span>
          © {{ date('Y') }} Noves Store · Made with <span aria-label="love" style="color: #ef4444;">♥</span> by
          <a href="https://www.facebook.com/hamdouiwassim" target="_blank" rel="noopener noreferrer" style="color: var(--color-lime-400); font-weight: 600; text-decoration: underline;">
            Wassim Hamdaoui
          </a>
        </span>
        <span>{{ __('store.currency') }} · {{ app()->getLocale() === 'fr' ? 'Français' : 'العربية' }}</span>
      </div>
    </div>
  </footer>

  @if(session('toast'))
    <div id="toast" class="toast is-visible" role="status" aria-live="polite">{{ session('toast') }}</div>
  @endif

  <!-- Mobile Bottom Tab Bar -->
  <nav class="mobile-bottom-tabs" aria-label="Mobile tabs">
    <a href="{{ route('store.index') }}" class="mobile-tab-item {{ request()->routeIs('store.index') && !request('promo') && !request('category') ? 'is-active' : '' }}">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
      </svg>
      <span>{{ __('store.home') }}</span>
    </a>
    <a href="{{ route('store.index') }}#catalog" class="mobile-tab-item {{ request('category') ? 'is-active' : '' }}">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
        <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
      </svg>
      <span>{{ __('store.sections') }}</span>
    </a>
    <a href="{{ route('store.index', ['promo' => 1]) }}#catalog" class="mobile-tab-item {{ request('promo') ? 'is-active' : '' }}">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
        <line x1="19" y1="5" x2="5" y2="19"/><circle cx="6.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/>
      </svg>
      <span>{{ __('store.promotions') }}</span>
    </a>
    <a href="{{ route('cart.index') }}" class="mobile-tab-item {{ request()->routeIs('cart.*') ? 'is-active' : '' }}">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
        <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
      </svg>
      <span>{{ __('store.cart_label') }}</span>
      @if($cartCount > 0)
        <span class="mobile-tab-badge">{{ $cartCount }}</span>
      @endif
    </a>
  </nav>

  <script>
    (() => {
      const root = document.documentElement;
      const sunIcon = document.getElementById('theme-icon-sun');
      const moonIcon = document.getElementById('theme-icon-moon');
      const applyTheme = (theme) => {
        const next = theme === 'dark' ? 'dark' : 'light';
        root.setAttribute('data-theme', next);
        if (sunIcon) sunIcon.style.display = next === 'dark' ? '' : 'none';
        if (moonIcon) moonIcon.style.display = next === 'dark' ? 'none' : '';
      };

      const saved = localStorage.getItem('noves_store_theme');
      applyTheme(saved || 'light');

      document.getElementById('theme-toggle')?.addEventListener('click', () => {
        const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        localStorage.setItem('noves_store_theme', next);
        applyTheme(next);
      });

      const mobileBtn = document.getElementById('mobile-menu-btn');
      const mobileNav = document.getElementById('mobile-nav');
      if (mobileBtn && mobileNav) {
        mobileBtn.addEventListener('click', () => {
          const open = !mobileNav.hidden;
          mobileNav.hidden = open;
          mobileBtn.setAttribute('aria-expanded', String(!open));
        });
      }

      const progressEl = document.getElementById('scroll-progress');
      if (progressEl) {
        window.addEventListener('scroll', () => {
          const maxScroll = document.documentElement.scrollHeight - window.innerHeight;
          const pct = maxScroll > 0 ? Math.min(100, (window.scrollY / maxScroll) * 100) : 0;
          progressEl.style.width = `${pct.toFixed(1)}%`;
        }, { passive: true });
      }

      const toast = document.getElementById('toast');
      if (toast) {
        setTimeout(() => toast.classList.remove('is-visible'), 2800);
      }
    })();
  </script>
  @stack('scripts')
</body>
</html>
