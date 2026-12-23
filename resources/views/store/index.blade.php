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
          <a href="#catalog" class="btn btn-primary">{{ __('store.hero_cta_catalog') }}</a>
          <a href="#estimator" class="btn btn-secondary">{{ __('store.hero_cta_estimator') }}</a>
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
          <button type="button" id="carousel-prev" class="btn btn-secondary btn-icon" aria-label="Prev">›</button>
          <button type="button" id="carousel-next" class="btn btn-secondary btn-icon" aria-label="Next">‹</button>
        </div>
      </div>

      <div id="carousel-track" class="carousel-track">
        @foreach($featuredProducts as $item)
          <article class="carousel-card">
            <a href="{{ route('store.product', $item) }}" class="product-media">
              @if($item->badge_text)
                <div class="product-badges"><span class="badge badge-{{ $item->badge_variant }}">{{ $item->badge_text }}</span></div>
              @endif
              <img src="{{ asset($item->image) }}" alt="{{ $item->localized_name }}" loading="lazy" />
            </a>
            <div class="product-body">
              <span class="product-category">{{ $item->category->localized_name }} · {{ $item->sku }}</span>
              <h3 class="product-title"><a href="{{ route('store.product', $item) }}">{{ $item->localized_name }}</a></h3>
              <div class="product-footer">
                <div class="price-block">
                  <span class="price-current">{{ number_format($item->price, 0, '.', ' ') }} {{ __('store.currency') }}</span>
                  <span class="price-unit">{{ $item->localized_unit }}</span>
                </div>
                <div class="card-actions">
                  <a href="{{ route('store.product', $item) }}" class="btn btn-secondary btn-sm">{{ __('store.details') }}</a>
                  <form method="POST" action="{{ route('cart.add') }}">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $item->id }}" />
                    <button type="submit" class="btn btn-primary btn-sm">{{ __('store.add_to_cart') }}</button>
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

      <div class="catalog-toolbar">
        <div class="filter-pills" role="group">
          <a href="{{ route('store.index', ['q' => $search, 'sort' => $sort]) }}#catalog"
             class="filter-pill" aria-pressed="{{ $activeCategorySlug === 'all' ? 'true' : 'false' }}">{{ __('store.all') }}</a>
          @foreach($categories as $cat)
            <a href="{{ route('store.index', ['category' => $cat->slug, 'q' => $search, 'sort' => $sort]) }}#catalog"
               class="filter-pill" aria-pressed="{{ $activeCategorySlug === $cat->slug ? 'true' : 'false' }}">
              {{ $cat->localized_name }}
            </a>
          @endforeach
        </div>

        <form method="GET" action="{{ route('store.index') }}#catalog" class="search-sort-group">
          <input type="hidden" name="category" value="{{ $activeCategorySlug }}" />
          <input type="hidden" name="sub" value="{{ $activeSubSlug }}" />
          <input name="q" type="search" value="{{ $search }}" class="input-control" placeholder="{{ __('store.search_placeholder') }}" />
          <select name="sort" class="input-control" onchange="this.form.submit()">
            <option value="featured" @selected($sort === 'featured')>{{ __('store.sort_featured') }}</option>
            <option value="price-asc" @selected($sort === 'price-asc')>{{ __('store.sort_price_asc') }}</option>
            <option value="price-desc" @selected($sort === 'price-desc')>{{ __('store.sort_price_desc') }}</option>
            <option value="alpha" @selected($sort === 'alpha')>{{ __('store.sort_alpha') }}</option>
          </select>
          <button type="submit" class="btn btn-secondary btn-sm">{{ __('store.search_btn') }}</button>
        </form>
      </div>

      @if($activeCategory && $activeCategory->children->isNotEmpty())
        <div class="subcategory-bar">
          <a href="{{ route('store.index', ['category' => $activeCategory->slug, 'q' => $search, 'sort' => $sort]) }}#catalog"
             class="sub-pill" aria-pressed="{{ $activeSubSlug === 'all' ? 'true' : 'false' }}">
            {{ __('store.all') }} ({{ $activeCategory->localized_name }})
          </a>
          @foreach($activeCategory->children as $sub)
            <a href="{{ route('store.index', ['category' => $activeCategory->slug, 'sub' => $sub->slug, 'q' => $search, 'sort' => $sort]) }}#catalog"
               class="sub-pill" aria-pressed="{{ $activeSubSlug === $sub->slug ? 'true' : 'false' }}">
              {{ $sub->localized_name }}
            </a>
          @endforeach
        </div>
      @endif

      <div class="product-grid {{ $isFiltered ? 'is-filtered' : '' }}">
        @forelse($products as $product)
          <div class="product-card-wrapper">
            <article class="product-card">
              <a href="{{ route('store.product', $product) }}" class="product-media">
                @if($product->badge_text)
                  <div class="product-badges"><span class="badge badge-{{ $product->badge_variant }}">{{ $product->badge_text }}</span></div>
                @endif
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
                    <span class="price-current">{{ number_format($product->price, 0, '.', ' ') }} {{ __('store.currency') }}</span>
                    <span class="price-unit">{{ $product->localized_unit }}</span>
                  </div>
                  <div class="card-actions">
                    <a href="{{ route('store.product', $product) }}" class="btn btn-secondary btn-sm">{{ __('store.details') }}</a>
                    <form method="POST" action="{{ route('cart.add') }}">
                      @csrf
                      <input type="hidden" name="product_id" value="{{ $product->id }}" />
                      <button type="submit" class="btn btn-primary btn-sm">{{ __('store.add_to_cart') }}</button>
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
            {{ __('store.est_btn') }}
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
  })();
</script>
@endpush
