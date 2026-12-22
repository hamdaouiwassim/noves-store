<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'نوفيس ستور — الطاقة الشمسية، الأنظمة الأمنية، المنزل الذكي والشبكات')</title>
  <meta name="description" content="المتجر الرسمي لشركة Noves Electric في تونس بالدينار التونسي." />
  <link rel="stylesheet" href="{{ asset('css/theme.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/components.css') }}" />
</head>
<body>
  <div class="announcement-bar">
    <strong>المتجر الرسمي Noves Electric</strong> — الطاقة الشمسية، الأمن، المنزل الذكي، الإضاءة والشبكات · الأسعار بالدينار التونسي (د.ت)
  </div>

  @php
    $sessionCart = session('cart', []);
    $cartCount = array_sum($sessionCart);
  @endphp

  <header class="site-header">
    <div id="scroll-progress" class="scroll-progress" aria-hidden="true"></div>
    <div class="container header-inner">
      <a href="{{ route('store.index') }}" class="brand" aria-label="الرئيسية Noves Store">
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

      <nav class="nav-links" aria-label="التنقل الرئيسي">
        <a href="{{ route('store.index') }}#catalog">المنتجات</a>
        <a href="{{ route('store.index') }}#solutions">الحلول</a>
        <a href="{{ route('store.index') }}#estimator">حاسبة الطاقة</a>
        <a href="{{ route('cart.index') }}">السلة والطلب</a>
      </nav>

      <div class="header-actions">
        <button type="button" id="theme-toggle" class="btn btn-ghost btn-icon" aria-label="تبديل المظهر">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="4" />
            <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" />
          </svg>
        </button>

        <a href="{{ route('cart.index') }}" class="btn btn-secondary cart-trigger" aria-label="سلة المشتريات">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="9" cy="21" r="1" />
            <circle cx="20" cy="21" r="1" />
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
          </svg>
          <span class="cart-label">السلة</span>
          <span class="cart-badge">{{ $cartCount }}</span>
        </a>

        <button type="button" id="mobile-menu-btn" class="btn btn-ghost btn-icon mobile-menu-btn" aria-label="القائمة" aria-expanded="false" aria-controls="mobile-nav">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <line x1="3" y1="6" x2="21" y2="6" />
            <line x1="3" y1="12" x2="21" y2="12" />
            <line x1="3" y1="18" x2="21" y2="18" />
          </svg>
        </button>
      </div>
    </div>

    <nav id="mobile-nav" class="mobile-nav" aria-label="تنقل الجوال" hidden>
      <a href="{{ route('store.index') }}#catalog">المنتجات</a>
      <a href="{{ route('store.index') }}#solutions">الحلول</a>
      <a href="{{ route('store.index') }}#estimator">حاسبة الطاقة</a>
      <a href="{{ route('cart.index') }}">السلة والطلب</a>
    </nav>
  </header>

  <main>
    @yield('content')
  </main>

  <footer id="support" class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <h4>نوفيس ستور — Noves Store</h4>
          <p style="font-size: 0.875rem; margin: 0; color: #94a3b8;">
            المتجر الرسمي لشركة Noves Electric للتجهيزات الكهربائية، الطاقة الشمسية، الأمن، المنزل الذكي والشبكات.
          </p>
        </div>
        <div>
          <h4>الأقسام</h4>
          <ul class="footer-links">
            <li><a href="{{ route('store.index', ['category' => 'photovoltaique']) }}#catalog">الطاقة الشمسية والبطاريات</a></li>
            <li><a href="{{ route('store.index', ['category' => 'alarme']) }}#catalog">الإنذار وكاميرات المراقبة</a></li>
            <li><a href="{{ route('store.index', ['category' => 'domotique']) }}#catalog">المنزل الذكي والبوابات</a></li>
            <li><a href="{{ route('store.index', ['category' => 'reseau']) }}#catalog">الشبكات والصوتيات</a></li>
          </ul>
        </div>
        <div>
          <h4>الهندسة والدعم</h4>
          <ul class="footer-links">
            <li><a href="{{ route('store.index') }}#estimator">حاسبة الطاقة الشمسية</a></li>
            <li><a href="{{ route('cart.index') }}">سلة المشتريات وإتمام الطلب</a></li>
            <li><a href="{{ route('admin.dashboard') }}">لوحة الإدارة</a></li>
          </ul>
        </div>
        <div>
          <h4>اتصل بنا</h4>
          <ul class="footer-links">
            <li>www.noves-engineering.com</li>
            <li>contact@noves-engineering.com</li>
            <li>الإثنين – الجمعة · 08:00–18:00</li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <span>© 2026 Noves Engineering · Noves Store (Laravel 13). جميع الحقوق محفوظة.</span>
        <span>د.ت · العربية الفصحى</span>
      </div>
    </div>
  </footer>

  @if(session('toast'))
    <div id="toast" class="toast is-visible" role="status" aria-live="polite">{{ session('toast') }}</div>
  @endif

  <script>
    (() => {
      const root = document.documentElement;
      const saved = localStorage.getItem('noves_store_theme');
      if (saved) root.setAttribute('data-theme', saved);

      document.getElementById('theme-toggle')?.addEventListener('click', () => {
        const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        root.setAttribute('data-theme', next);
        localStorage.setItem('noves_store_theme', next);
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
