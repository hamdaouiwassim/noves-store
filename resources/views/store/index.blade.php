@extends('layouts.app')

@section('content')
  <!-- Hero -->
  <section class="hero">
    <div class="container hero-grid">
      <div>
        <span class="hero-eyebrow">{{ __('store.hero_eyebrow') }}</span>
        <h1>{{ __('store.hero_title') }}</h1>
        <p>{{ __('store.hero_desc') }}</p>
        <ul class="hero-checklist">
          <li>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12" /></svg>
            {{ __('store.hero_c1') }}
          </li>
          <li>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12" /></svg>
            {{ __('store.hero_c2') }}
          </li>
          <li>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12" /></svg>
            {{ __('store.hero_c3') }}
          </li>
          <li>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12" /></svg>
            {{ __('store.hero_c4') }}
          </li>
        </ul>
        <div class="hero-ctas">
          <a href="#catalog" class="btn btn-primary">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
              <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
            </svg>
            <span>{{ __('store.hero_cta_catalog') }}</span>
          </a>
          <a href="#estimator" class="btn btn-secondary">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
              <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/>
            </svg>
            <span>{{ __('store.hero_cta_estimator') }}</span>
          </a>
        </div>
      </div>

      <aside class="hero-panel-card" aria-label="{{ __('store.eco_title') }}">
        <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.5rem;">
          <strong style="font-size: 0.95rem;">{{ __('store.eco_title') }}</strong>
          <span class="badge badge-eco">{{ __('store.eco_badge') }}</span>
        </div>
        <div class="hero-domain-grid">
          <a href="{{ route('store.index', ['category' => 'photovoltaique']) }}#catalog" class="domain-tile">
            <span class="domain-tag">01</span>
            <strong>{{ __('store.hero_c1') }}</strong>
          </a>
          <a href="{{ route('store.index', ['category' => 'alarme']) }}#catalog" class="domain-tile">
            <span class="domain-tag">02</span>
            <strong>{{ __('store.hero_c2') }}</strong>
          </a>
          <a href="{{ route('store.index', ['category' => 'domotique']) }}#catalog" class="domain-tile">
            <span class="domain-tag">03</span>
            <strong>{{ __('store.hero_c3') }}</strong>
          </a>
          <a href="{{ route('store.index', ['category' => 'reseau']) }}#catalog" class="domain-tile">
            <span class="domain-tag">04</span>
            <strong>{{ __('store.hero_c4') }}</strong>
          </a>
        </div>
      </aside>
    </div>
  </section>

  <!-- Bento Solutions -->
  <section id="solutions" class="section" style="padding-bottom: 0;">
    <div class="container">
      <div class="section-header">
        <div>
          <h2>{{ __('store.solutions_title') }}</h2>
          <p class="section-subtitle">{{ __('store.solutions_sub') }}</p>
        </div>
      </div>

      <div class="bento-solutions">
        <article class="solution-card solution-featured">
          <div>
            <span class="badge badge-solar" style="margin-bottom: 0.75rem;">PV</span>
            <h3>{{ __('store.hero_c1') }}</h3>
            <p>{{ __('store.hero_desc') }}</p>
          </div>
          <div class="sub-chip-preview">
            @foreach($categories->firstWhere('slug', 'photovoltaique')?->children ?? [] as $sub)
              <span>{{ $sub->localized_name }}</span>
            @endforeach
          </div>
        </article>

        <article class="solution-card">
          <h3>{{ __('store.hero_c2') }}</h3>
          <p>GSM/Wi-Fi · IP 4K PoE</p>
        </article>
        <article class="solution-card">
          <h3>{{ __('store.hero_c3') }}</h3>
          <p>Zigbee 3.0 · IP66 LED</p>
        </article>
        <article class="solution-card">
          <h3>{{ __('store.hero_c4') }}</h3>
          <p>PoE+ · Cat6A S/FTP · DSP</p>
        </article>
        <article class="solution-card">
          <h3>Noves Engineering</h3>
          <p>{{ $storeSettings['working_hours'] }}</p>
        </article>
      </div>
    </div>
  </section>

  <!-- Auto-Play Carousel -->
  <section id="featured-carousel" class="section" style="padding-bottom: 0;">
    <div class="container">
      <div class="section-header">
        <div>
          <h2>{{ __('store.carousel_title') }}</h2>
          <p class="section-subtitle">{{ __('store.carousel_sub') }}</p>
        </div>
        <div class="carousel-controls">
          <button type="button" id="carousel-prev" class="btn btn-secondary btn-icon" aria-label="Prev">{{ app()->getLocale() === 'ar' ? '›' : '‹' }}</button>
          <button type="button" id="carousel-next" class="btn btn-secondary btn-icon" aria-label="Next">{{ app()->getLocale() === 'ar' ? '‹' : '›' }}</button>
        </div>
      </div>

      <div id="carousel-track" class="carousel-track">
        @foreach($featuredProducts as $item)
          <article class="carousel-card">
            <a href="{{ route('store.product', $item) }}" class="product-media">
              <div class="product-badges">
                @if($item->isOnPromo())
                  <span class="badge badge-promo">-{{ $item->discountPercent() }}%</span>
                @endif
                @if($item->badge_text)
                  <span class="badge badge-{{ $item->badge_variant }}">{{ $item->badge_text }}</span>
                @endif
              </div>
              <img src="{{ asset($item->image) }}" alt="{{ $item->localized_name }}" loading="lazy" />
            </a>
            <div class="product-body">
              <span class="product-category">{{ $item->category->localized_name }} · {{ $item->sku }}</span>
              <h3 class="product-title"><a href="{{ route('store.product', $item) }}">{{ $item->localized_name }}</a></h3>
              <div class="product-footer">
                <div class="price-block">
                  <span class="price-current">
                    <bdi dir="ltr">{{ number_format($item->effectivePrice(), 0, '.', ' ') }}</bdi>
                    <span>{{ __('store.currency') }}</span>
                  </span>
                  @if($item->isOnPromo())
                    <del class="price-old"><bdi dir="ltr">{{ number_format($item->price, 0, '.', ' ') }}</bdi> <span>{{ __('store.currency') }}</span></del>
                  @endif
                  <span class="price-unit">{{ $item->localized_unit }}</span>
                </div>
                <div class="card-actions">
                  <a href="{{ route('store.product', $item) }}" class="btn btn-secondary btn-sm">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                      <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                    </svg>
                    <span>{{ __('store.details') }}</span>
                  </a>
                  <form method="POST" action="{{ route('cart.add') }}">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $item->id }}" />
                    <button type="submit" class="btn btn-primary btn-sm">
                      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                      </svg>
                      <span>{{ __('store.add_to_cart') }}</span>
                    </button>
                  </form>
                </div>
              </div>
            </div>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Catalog -->
  <section id="catalog" class="section">
    <div class="container">
      <div class="section-header">
        <div>
          <h2>{{ __('store.catalog_title') }}</h2>
          <p class="section-subtitle">{{ __('store.catalog_sub') }}</p>
        </div>
        <span class="badge badge-neutral">{{ $products->count() }}</span>
      </div>

      <div class="catalog-shell">
        <!-- Sticky Floating Sidebar (Desktop) -->
        <aside class="floating-cat-sidebar" aria-label="{{ __('store.browse_by_category') }}">
          <h3 class="sidebar-heading">{{ __('store.sections') }}</h3>
          <nav class="sidebar-cat-list">
            <a href="{{ route('store.index', ['q' => $search, 'sort' => $sort]) }}#catalog"
               class="sidebar-cat-link {{ $activeCategorySlug === 'all' && !$promoOnly ? 'is-active' : '' }}">
              <span class="sidebar-cat-left">
                @include('partials.category-icon', ['slug' => 'all'])
                <span>{{ __('store.all') }}</span>
              </span>
              <span class="sidebar-count">{{ $categories->sum('products_count') }}</span>
            </a>

            @if($promoCount > 0)
              <a href="{{ route('store.index', ['promo' => 1, 'q' => $search, 'sort' => $sort]) }}#catalog"
                 class="sidebar-cat-link {{ $promoOnly ? 'is-active' : '' }}">
                <span class="sidebar-cat-left">
                  <span style="color: #dc2626; font-weight: 800;">%</span>
                  <span>{{ __('store.promotions') }}</span>
                </span>
                <span class="sidebar-count">{{ $promoCount }}</span>
              </a>
            @endif

            @foreach($categories as $cat)
              <a href="{{ route('store.index', ['category' => $cat->slug, 'q' => $search, 'sort' => $sort]) }}#catalog"
                 class="sidebar-cat-link {{ $activeCategorySlug === $cat->slug ? 'is-active' : '' }}">
                <span class="sidebar-cat-left">
                  @include('partials.category-icon', ['slug' => $cat->slug])
                  <span>{{ $cat->localized_name }}</span>
                </span>
                <span class="sidebar-count">{{ $cat->products_count }}</span>
              </a>

              @if($cat->children->isNotEmpty() && $activeCategorySlug === $cat->slug)
                <div class="sidebar-sublist">
                  <a href="{{ route('store.index', ['category' => $cat->slug, 'q' => $search, 'sort' => $sort]) }}#catalog"
                     class="sidebar-sublink {{ $activeSubSlug === 'all' ? 'is-active' : '' }}">
                    <span>{{ __('store.all') }}</span>
                    <span>{{ $cat->products_count }}</span>
                  </a>
                  @foreach($cat->children as $sub)
                    <a href="{{ route('store.index', ['category' => $cat->slug, 'sub' => $sub->slug, 'q' => $search, 'sort' => $sort]) }}#catalog"
                       class="sidebar-sublink {{ $activeSubSlug === $sub->slug ? 'is-active' : '' }}">
                      <span>{{ $sub->localized_name }}</span>
                      <span>{{ $sub->products_count }}</span>
                    </a>
                  @endforeach
                </div>
              @endif
            @endforeach
          </nav>
        </aside>

        <div>
          <!-- Mobile Visual Category Strip (< 960px) -->
          <div class="cat-hub-grid" role="group" aria-label="{{ __('store.browse_by_category') }}">
            <a href="{{ route('store.index', ['q' => $search, 'sort' => $sort]) }}#catalog"
               class="cat-hub-card" aria-pressed="{{ $activeCategorySlug === 'all' ? 'true' : 'false' }}">
              <span class="cat-hub-icon">@include('partials.category-icon', ['slug' => 'all'])</span>
              <span class="cat-hub-meta">
                <strong>{{ __('store.all') }}</strong>
                <span>{{ $categories->sum('products_count') }} {{ __('store.products_word') }}</span>
              </span>
            </a>
            @foreach($categories as $cat)
              <a href="{{ route('store.index', ['category' => $cat->slug, 'q' => $search, 'sort' => $sort]) }}#catalog"
                 class="cat-hub-card" aria-pressed="{{ $activeCategorySlug === $cat->slug ? 'true' : 'false' }}">
                <span class="cat-hub-icon">@include('partials.category-icon', ['slug' => $cat->slug])</span>
                <span class="cat-hub-meta">
                  <strong>{{ $cat->localized_name }}</strong>
                  <span>{{ $cat->products_count }} {{ __('store.products_word') }}</span>
                </span>
              </a>
            @endforeach
          </div>

          <div class="catalog-toolbar" style="justify-content: flex-end;">
            <form method="GET" action="{{ route('store.index') }}#catalog" class="search-sort-group" style="width: 100%; justify-content: space-between;">
              <input type="hidden" name="category" value="{{ $activeCategorySlug }}" />
              <input type="hidden" name="sub" value="{{ $activeSubSlug }}" />
              <input name="q" type="search" value="{{ $search }}" class="input-control" style="flex: 1;" placeholder="{{ __('store.search_placeholder') }}" />
              <div style="display: flex; gap: 0.5rem; align-items: center;">
                <select name="sort" class="input-control" onchange="this.form.submit()">
                  <option value="featured" @selected($sort === 'featured')>{{ __('store.sort_featured') }}</option>
                  <option value="price-asc" @selected($sort === 'price-asc')>{{ __('store.sort_price_asc') }}</option>
                  <option value="price-desc" @selected($sort === 'price-desc')>{{ __('store.sort_price_desc') }}</option>
                  <option value="alpha" @selected($sort === 'alpha')>{{ __('store.sort_alpha') }}</option>
                </select>
                <button type="submit" class="btn btn-secondary btn-sm">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
                  </svg>
                  <span>{{ __('store.search_btn') }}</span>
                </button>
              </div>
            </form>
          </div>

          @if($activeCategory && $activeCategory->children->isNotEmpty())
            <div class="subcategory-bar">
              <span class="sub-bar-label">{{ __('store.subcategories_label') }}</span>
              <a href="{{ route('store.index', ['category' => $activeCategory->slug, 'q' => $search, 'sort' => $sort]) }}#catalog"
                 class="sub-pill" aria-pressed="{{ $activeSubSlug === 'all' ? 'true' : 'false' }}">
                {{ __('store.all') }} ({{ $activeCategory->products_count }})
              </a>
              @foreach($activeCategory->children as $sub)
                <a href="{{ route('store.index', ['category' => $activeCategory->slug, 'sub' => $sub->slug, 'q' => $search, 'sort' => $sort]) }}#catalog"
                   class="sub-pill" aria-pressed="{{ $activeSubSlug === $sub->slug ? 'true' : 'false' }}">
                  {{ $sub->localized_name }} ({{ $sub->products_count }})
                </a>
              @endforeach
            </div>
          @endif

          <div class="product-grid {{ $isFiltered ? 'is-filtered' : '' }}">
            @forelse($products as $product)
              <div class="product-card-wrapper">
                <article class="product-card">
                  <a href="{{ route('store.product', $product) }}" class="product-media">
                    <div class="product-badges">
                      @if($product->isOnPromo())
                        <span class="badge badge-promo">-{{ $product->discountPercent() }}%</span>
                      @endif
                      @if($product->badge_text)
                        <span class="badge badge-{{ $product->badge_variant }}">{{ $product->badge_text }}</span>
                      @endif
                    </div>
                    <img src="{{ asset($product->image) }}" alt="{{ $product->localized_name }}" loading="lazy" />
                  </a>
                  <div class="product-body">
                    <span class="product-category">{{ $product->category->localized_name }} · {{ $product->sku }}</span>
                    <h3 class="product-title"><a href="{{ route('store.product', $product) }}">{{ $product->localized_name }}</a></h3>
                    <p class="product-desc">{{ $product->localized_short_desc }}</p>
                    <div class="spec-chips">
                      @foreach($product->specs_json as $spec)
                        <span class="spec-chip">{{ $spec }}</span>
                      @endforeach
                    </div>
                    <div class="product-footer">
                      <div class="price-block">
                        <span class="price-current">
                          <bdi dir="ltr">{{ number_format($product->effectivePrice(), 0, '.', ' ') }}</bdi>
                          <span>{{ __('store.currency') }}</span>
                        </span>
                        @if($product->isOnPromo())
                          <del class="price-old"><bdi dir="ltr">{{ number_format($product->price, 0, '.', ' ') }}</bdi> <span>{{ __('store.currency') }}</span></del>
                        @endif
                        <span class="price-unit">{{ $product->localized_unit }}</span>
                      </div>
                      <div class="card-actions">
                        <a href="{{ route('store.product', $product) }}" class="btn btn-secondary btn-sm">
                          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                          </svg>
                          <span>{{ __('store.details') }}</span>
                        </a>
                        <form method="POST" action="{{ route('cart.add') }}">
                          @csrf
                          <input type="hidden" name="product_id" value="{{ $product->id }}" />
                          <button type="submit" class="btn btn-primary btn-sm">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                              <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                            </svg>
                            <span>{{ __('store.add_to_cart') }}</span>
                          </button>
                        </form>
                      </div>
                    </div>
                  </div>
                </article>
              </div>
            @empty
              <div style="grid-column: 1 / -1; text-align: center; padding: 3rem 1rem; background: var(--bg-surface); border: 1px dashed var(--border-strong); border-radius: var(--radius-lg);">
                <p style="margin: 0 0 1rem; color: var(--text-secondary);">{{ __('store.empty_catalog') }}</p>
                <a href="{{ route('store.index') }}#catalog" class="btn btn-secondary btn-sm">{{ __('store.reset_filters') }}</a>
              </div>
            @endforelse
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Solar Estimator -->
  <section id="estimator" class="section" style="padding-top: 0;">
    <div class="container">
      <div class="estimator-card">
        <div class="estimator-controls">
          <div>
            <h2 style="margin: 0 0 0.4rem;">{{ __('store.est_title') }}</h2>
            <p class="section-subtitle">{{ __('store.est_sub') }}</p>
          </div>
          <div class="field-group">
            <label for="daily-kwh">
              <span>{{ __('store.est_daily') }}</span>
              <strong id="daily-kwh-value">18 kWh</strong>
            </label>
            <input id="daily-kwh" type="range" min="5" max="60" value="18" step="1" />
          </div>
          <div class="field-group">
            <label for="sun-hours">
              <span>{{ __('store.est_sun') }}</span>
              <strong id="sun-hours-value">4.5 h</strong>
            </label>
            <input id="sun-hours" type="range" min="2.5" max="7" value="4.5" step="0.5" />
          </div>
          <div class="field-group">
            <label for="backup-days"><span>{{ __('store.est_backup') }}</span></label>
            <select id="backup-days" class="input-control">
              <option value="0.5">0.5</option>
              <option value="1" selected>1</option>
              <option value="2">2</option>
            </select>
          </div>
        </div>

        <div class="estimator-result">
          <span class="badge badge-solar">{{ __('store.est_spec') }}</span>
          <div class="estimator-metrics">
            <div class="metric-box"><strong id="est-array-kw">5.0 kWc</strong><span>PV</span></div>
            <div class="metric-box"><strong id="est-panel-count">9</strong><span>550 Wc</span></div>
            <div class="metric-box"><strong id="est-battery-kwh">20 kWh</strong><span>LiFePO4</span></div>
            <div class="metric-box"><strong id="est-savings">1 051 {{ __('store.currency') }}</strong><span>/ an</span></div>
          </div>
          <a href="{{ route('store.index', ['category' => 'photovoltaique']) }}#catalog" class="btn btn-primary" style="width: 100%;">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>
            </svg>
            <span>{{ __('store.est_btn') }}</span>
          </a>
        </div>
      </div>
    </div>
  </section>
@endsection

@push('scripts')
<script>
  (() => {
    const track = document.getElementById('carousel-track');
    const isRTL = () => track && getComputedStyle(track).direction === 'rtl';
    const stepWidth = () => {
      const card = track?.querySelector('.carousel-card');
      return card ? card.offsetWidth + 16 : 300;
    };
    const nextSlide = () => {
      if (!track) return;
      const dir = isRTL() ? -1 : 1;
      const maxScroll = track.scrollWidth - track.clientWidth;
      if (Math.abs(track.scrollLeft) >= maxScroll - 8) {
        track.scrollTo({ left: 0, behavior: 'smooth' });
      } else {
        track.scrollBy({ left: dir * stepWidth(), behavior: 'smooth' });
      }
    };
    document.getElementById('carousel-prev')?.addEventListener('click', () => {
      if (!track) return;
      const dir = isRTL() ? -1 : 1;
      if (Math.abs(track.scrollLeft) <= 4) track.scrollTo({ left: dir * track.scrollWidth, behavior: 'smooth' });
      else track.scrollBy({ left: -dir * stepWidth(), behavior: 'smooth' });
    });
    document.getElementById('carousel-next')?.addEventListener('click', nextSlide);

    if (track && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      let timer = setInterval(nextSlide, 3500);
      const pause = () => clearInterval(timer);
      const resume = () => { clearInterval(timer); timer = setInterval(nextSlide, 3500); };
      track.addEventListener('mouseenter', pause);
      track.addEventListener('mouseleave', resume);
      track.addEventListener('touchstart', pause, { passive: true });
      track.addEventListener('touchend', resume, { passive: true });
    }

    const dailyInput = document.getElementById('daily-kwh');
    const sunInput = document.getElementById('sun-hours');
    const backupSelect = document.getElementById('backup-days');
    const currency = @json(__('store.currency'));
    if (dailyInput && sunInput && backupSelect) {
      const updateEst = () => {
        const d = Number(dailyInput.value);
        const s = Number(sunInput.value);
        const b = Number(backupSelect.value);
        document.getElementById('daily-kwh-value').textContent = `${d} kWh`;
        document.getElementById('sun-hours-value').textContent = `${s} h`;
        const kw = (d / (s * 0.8)).toFixed(1);
        document.getElementById('est-array-kw').textContent = `${kw} kWc`;
        document.getElementById('est-panel-count').textContent = `${Math.ceil((Number(kw) * 1000) / 550)}`;
        document.getElementById('est-battery-kwh').textContent = `${Math.ceil((d * b) / 0.85 / 5) * 5} kWh`;
        document.getElementById('est-savings').textContent = `${new Intl.NumberFormat('fr-FR').format(Math.round(d * 365 * 0.16))} ${currency}`;
      };
      dailyInput.addEventListener('input', updateEst);
      sunInput.addEventListener('input', updateEst);
      backupSelect.addEventListener('change', updateEst);
      updateEst();
    }

    // Landing Scroll-Reveal Animations
    const revealTargets = document.querySelectorAll('.solution-card, .carousel-card, .cat-hub-card, .product-card-wrapper, .estimator-card');
    if (revealTargets.length && 'IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      revealTargets.forEach((el, idx) => {
        el.classList.add('reveal-up');
        el.style.transitionDelay = `${(idx % 4) * 65}ms`;
      });

      const obs = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.1, rootMargin: '0px 0px -24px 0px' });

      revealTargets.forEach((el) => obs.observe(el));
    }
  })();
</script>
@endpush
