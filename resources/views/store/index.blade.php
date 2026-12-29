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

  <!-- Solar Simulator (Option-Driven 3-Step Stepper: On-Grid & Off-Grid) -->
  <section id="estimator" class="section" style="padding-top: 0;">
    <div class="container">
      <div class="estimator-card">
        <div class="estimator-controls">
          <div>
            <h2 style="margin: 0 0 0.4rem;">{{ __('store.est_title') }}</h2>
            <p class="section-subtitle">{{ __('store.est_sub') }}</p>
          </div>

          <!-- Stepper Header -->
          <div class="sim-stepper" role="tablist" aria-label="{{ __('store.est_title') }}">
            <button type="button" class="sim-step-btn is-active" data-step="1" role="tab" aria-selected="true">
              <span class="sim-step-num">1</span>
              <span class="sim-step-label">{{ __('store.sim_step_1') }}</span>
            </button>
            <button type="button" class="sim-step-btn" data-step="2" role="tab" aria-selected="false">
              <span class="sim-step-num">2</span>
              <span id="sim-step-2-label" class="sim-step-label">{{ __('store.sim_step_2_ongrid') }}</span>
            </button>
            <button type="button" class="sim-step-btn" data-step="3" role="tab" aria-selected="false">
              <span class="sim-step-num">3</span>
              <span class="sim-step-label">{{ __('store.sim_step_3') }}</span>
            </button>
          </div>

          <!-- Step 1: System Option & Governorate -->
          <div id="sim-step-1" class="sim-step-panel">
            <div class="sim-mode-grid" role="radiogroup" aria-label="{{ __('store.sim_step_1') }}">
              <button type="button" id="sim-tab-ongrid" class="sim-mode-card is-active" role="radio" aria-checked="true" data-mode="ongrid">
                <span class="sim-mode-icon">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                </span>
                <span class="sim-mode-text">
                  <strong>{{ __('store.sim_ongrid') }}</strong>
                  <small>{{ __('store.sim_ongrid_desc') }}</small>
                </span>
              </button>
              <button type="button" id="sim-tab-offgrid" class="sim-mode-card" role="radio" aria-checked="false" data-mode="offgrid">
                <span class="sim-mode-icon">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="7" width="16" height="10" rx="2"/><line x1="22" y1="11" x2="22" y2="13"/></svg>
                </span>
                <span class="sim-mode-text">
                  <strong>{{ __('store.sim_offgrid') }}</strong>
                  <small>{{ __('store.sim_offgrid_desc') }}</small>
                </span>
              </button>
            </div>

            <div class="field-group">
              <label for="sim-gov"><span>{{ __('store.sim_gov') }}</span></label>
              <select id="sim-gov" class="input-control sim-gov-select"></select>
              <div id="sim-gov-hint" class="sim-hint-pill"></div>
            </div>

            <div class="sim-step-nav">
              <span></span>
              <button type="button" id="sim-next-1" class="btn btn-primary btn-sm">
                <span>{{ __('store.sim_next') }}</span>
              </button>
            </div>
          </div>

          <!-- Step 2: Option-Specific Requirements & Calculation -->
          <div id="sim-step-2" class="sim-step-panel" hidden>
            <!-- On-Grid Step 2 -->
            <div id="sim-panel-ongrid" class="sim-panel">
              <div class="form-row-2">
                <div class="field-group">
                  <label for="sim-og-kwh"><span>{{ __('store.sim_consumption') }}</span></label>
                  <input id="sim-og-kwh" type="number" min="1" step="10" value="600" class="input-control" />
                </div>
                <div class="field-group">
                  <label for="sim-og-period"><span>{{ __('store.sim_period') }}</span></label>
                  <select id="sim-og-period" class="input-control">
                    <option value="12">{{ __('store.sim_period_1') }}</option>
                    <option value="6" selected>{{ __('store.sim_period_2') }}</option>
                    <option value="2">{{ __('store.sim_period_6') }}</option>
                  </select>
                </div>
              </div>

              <div class="field-group">
                <label for="sim-og-calibre"><span>{{ __('store.sim_calibre') }}</span></label>
                <select id="sim-og-calibre" class="input-control">
                  <option value="10">10A (≈ 2.2 kW)</option>
                  <option value="16">16A (≈ 3.5 kW)</option>
                  <option value="20">20A (≈ 4.4 kW)</option>
                  <option value="25">25A (≈ 5.5 kW)</option>
                  <option value="32" selected>32A (Max 6 kWc - 220V)</option>
                  <option value="63">63A (Triphasé / &gt; 6 kWc)</option>
                </select>
              </div>

              <div class="sim-formula-box">
                <span class="sim-formula-title">{{ __('store.sim_formula_label') }}</span>
                <div id="sim-og-formula" class="sim-formula-eq" dir="ltr"></div>
                <div id="sim-og-status" class="sim-status-pill"></div>
              </div>
            </div>

            <!-- Off-Grid Step 2 -->
            <div id="sim-panel-offgrid" class="sim-panel" hidden>
              <div class="field-group">
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; flex-wrap: wrap;">
                  <label style="margin: 0;"><span>{{ __('store.sim_appliances') }}</span></label>
                  <button type="button" id="sim-add-appliance" class="btn btn-secondary btn-sm">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    <span>{{ __('store.sim_add_appliance') }}</span>
                  </button>
                </div>
                <div id="sim-appliances-list" class="sim-appliances-list"></div>
              </div>

              <div class="sim-formula-box">
                <span class="sim-formula-title">{{ __('store.sim_formula_label') }}</span>
                <div id="sim-off-formula" class="sim-formula-eq" dir="ltr"></div>
              </div>
            </div>

            <div id="sim-step2-error" class="sim-warning" style="margin-bottom: 0;" hidden></div>

            <div class="sim-step-nav">
              <button type="button" id="sim-prev-2" class="btn btn-secondary btn-sm">
                <span>{{ __('store.sim_prev') }}</span>
              </button>
              <button type="button" id="sim-next-2" class="btn btn-primary btn-sm">
                <span>{{ __('store.sim_next') }}</span>
              </button>
            </div>
          </div>

          <!-- Step 3: Client Info & Devis Preview -->
          <div id="sim-step-3" class="sim-step-panel" hidden>
            <div class="form-row-2 sim-client-row">
              <div class="field-group">
                <label for="sim-client-name"><span>{{ __('store.sim_client_name') }} *</span></label>
                <input id="sim-client-name" type="text" class="input-control" placeholder="{{ __('store.sim_name_placeholder') }}" />
              </div>
              <div class="field-group">
                <label for="sim-client-phone"><span>{{ __('store.sim_client_phone') }} *</span></label>
                <input id="sim-client-phone" type="tel" dir="ltr" class="input-control" placeholder="{{ __('store.sim_phone_placeholder') }}" />
              </div>
            </div>

            <div class="field-group">
              <label for="sim-devis-preview"><span>{{ __('store.sim_devis_preview') }}</span></label>
              <pre id="sim-devis-preview" class="sim-devis-preview"></pre>
            </div>

            <div id="sim-client-error" class="sim-warning" style="margin-bottom: 0;" hidden>
              {{ __('store.sim_fill_client') }}
            </div>

            <div class="sim-step-nav">
              <button type="button" id="sim-prev-3" class="btn btn-secondary btn-sm">
                <span>{{ __('store.sim_prev') }}</span>
              </button>
              <button type="button" id="sim-step3-wa" class="btn btn-primary btn-sm">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                <span>{{ __('store.sim_whatsapp_btn') }}</span>
              </button>
            </div>
          </div>
        </div>

        <div class="estimator-result">
          <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; flex-wrap: wrap;">
            <span class="badge badge-solar">{{ __('store.est_spec') }}</span>
            <span id="sim-res-mode-badge" class="badge badge-neutral">On-Grid</span>
          </div>
          <div class="estimator-metrics">
            <div class="metric-box"><strong id="sim-res-kwc">2.3 kWc</strong><span id="sim-res-kwc-label">{{ __('store.sim_kwc_rec') }}</span></div>
            <div class="metric-box"><strong id="sim-res-energy">3 600 kWh</strong><span id="sim-res-energy-label">{{ __('store.sim_annual_kwh') }}</span></div>
            <div class="metric-box"><strong id="sim-res-irrad">1 630 kWh</strong><span id="sim-res-irrad-label">{{ __('store.sim_irradiation') }}</span></div>
            <div class="metric-box"><strong id="sim-res-panels">5</strong><span>{{ __('store.sim_panels') }}</span></div>
          </div>

          <div id="sim-calibre-warning" class="sim-warning" hidden></div>

          <div class="sim-actions">
            <a id="sim-whatsapp-btn" href="#" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="width: 100%;">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
              <span>{{ __('store.sim_whatsapp_btn') }}</span>
            </a>
            <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
              <button type="button" id="sim-copy-btn" class="btn btn-secondary btn-sm" style="flex: 1 1 160px;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                <span>{{ __('store.sim_devis_btn') }}</span>
              </button>
              <a href="{{ route('store.index', ['category' => 'photovoltaique']) }}#catalog" class="btn btn-secondary btn-sm" style="flex: 1 1 160px;">
                <span>{{ __('store.est_btn') }}</span>
              </a>
            </div>
          </div>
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

    // Tunisia Solar Simulator (On-Grid & Off-Grid)
    const governorates = [
      { id: 'jendouba', ar: 'جندوبة', fr: 'Jendouba', daily: 4.5, annual: 1480 },
      { id: 'manouba', ar: 'منوبة', fr: 'Manouba', daily: 4.8, annual: 1570 },
      { id: 'ben_arous', ar: 'بن عروس', fr: 'Ben Arous', daily: 4.9, annual: 1590 },
      { id: 'beja', ar: 'باجة', fr: 'Béja', daily: 4.5, annual: 1500 },
      { id: 'tunis', ar: 'تونس', fr: 'Tunis', daily: 4.9, annual: 1580 },
      { id: 'nabeul', ar: 'نابل', fr: 'Nabeul', daily: 5.0, annual: 1600 },
      { id: 'bizerte', ar: 'بنزرت', fr: 'Bizerte', daily: 4.6, annual: 1520 },
      { id: 'ariana', ar: 'أريانة', fr: 'Ariana', daily: 4.9, annual: 1580 },
      { id: 'zaghouan', ar: 'زغوان', fr: 'Zaghouan', daily: 5.0, annual: 1610 },
      { id: 'kef', ar: 'الكاف', fr: 'Le Kef', daily: 4.8, annual: 1550 },
      { id: 'siliana', ar: 'سليانة', fr: 'Siliana', daily: 4.9, annual: 1580 },
      { id: 'sousse', ar: 'سوسة', fr: 'Sousse', daily: 5.1, annual: 1630 },
      { id: 'monastir', ar: 'المنستير', fr: 'Monastir', daily: 5.1, annual: 1640 },
      { id: 'mahdia', ar: 'المهدية', fr: 'Mahdia', daily: 5.2, annual: 1660 },
      { id: 'kairouan', ar: 'القيروان', fr: 'Kairouan', daily: 5.2, annual: 1670 },
      { id: 'kasserine', ar: 'القصرين', fr: 'Kasserine', daily: 5.3, annual: 1680 },
      { id: 'sfax', ar: 'صفاقس', fr: 'Sfax', daily: 5.3, annual: 1690 },
      { id: 'sidi_bouzid', ar: 'سيدي بوزيد', fr: 'Sidi Bouzid', daily: 5.4, annual: 1720 },
      { id: 'gabes', ar: 'قابس', fr: 'Gabès', daily: 5.5, annual: 1740 },
      { id: 'gafsa', ar: 'قفصة', fr: 'Gafsa', daily: 5.6, annual: 1760 },
      { id: 'medenine', ar: 'مدنين', fr: 'Médenine', daily: 5.7, annual: 1780 },
      { id: 'tataouine', ar: 'تطاوين', fr: 'Tataouine', daily: 5.8, annual: 1800 },
      { id: 'tozeur', ar: 'توزر', fr: 'Tozeur', daily: 5.8, annual: 1820 },
      { id: 'kebili', ar: 'قبلي', fr: 'Kébili', daily: 5.9, annual: 1830 }
    ];

    const appliancesCatalog = [
      { id: 'lighting', ar: 'إنارة (60W)', fr: 'Éclairage (60W)', watts: 60 },
      { id: 'tv', ar: 'تلفاز (80W)', fr: 'TV (80W)', watts: 80 },
      { id: 'washer', ar: 'غسالة ملابس (1000W)', fr: 'Lave-linge (1000W)', watts: 1000 },
      { id: 'fridge', ar: 'ثلاجة (150W)', fr: 'Réfrigérateur (150W)', watts: 150 },
      { id: 'clim9', ar: 'مكيف 9000 BTU (800W)', fr: 'Clim 9000 BTU (800W)', watts: 800 },
      { id: 'clim12', ar: 'مكيف 12000 BTU (1125W)', fr: 'Clim 12000 BTU (1125W)', watts: 1125 },
      { id: 'clim18', ar: 'مكيف 18000 BTU (1700W)', fr: 'Clim 18000 BTU (1700W)', watts: 1700 },
      { id: 'clim24', ar: 'مكيف 24000 BTU (2250W)', fr: 'Clim 24000 BTU (2250W)', watts: 2250 },
      { id: 'custom', ar: @json(__('store.sim_other_appliance')), fr: @json(__('store.sim_other_appliance')), watts: 0 }
    ];

    const calibreMaxKw = { '10': 2.2, '16': 3.5, '20': 4.4, '25': 5.5, '32': 6.0, '63': 12.0 };
    const locale = @json(app()->getLocale());
    const isFr = locale === 'fr';
    @php
      $rawSimWa = preg_replace('/\D+/', '', $storeSettings['simulator_whatsapp'] ?: ($storeSettings['whatsapp'] ?: $storeSettings['phone']));
      if (strlen($rawSimWa) === 8) {
          $rawSimWa = '216' . $rawSimWa;
      }
    @endphp
    const storeWa = @json($rawSimWa);

    const tabOnGrid = document.getElementById('sim-tab-ongrid');
    const tabOffGrid = document.getElementById('sim-tab-offgrid');
    const panelOnGrid = document.getElementById('sim-panel-ongrid');
    const panelOffGrid = document.getElementById('sim-panel-offgrid');
    const govSelect = document.getElementById('sim-gov');
    const govHint = document.getElementById('sim-gov-hint');
    const step2Label = document.getElementById('sim-step-2-label');
    const ogKwh = document.getElementById('sim-og-kwh');
    const ogPeriod = document.getElementById('sim-og-period');
    const ogCalibre = document.getElementById('sim-og-calibre');
    const ogFormula = document.getElementById('sim-og-formula');
    const ogStatus = document.getElementById('sim-og-status');
    const offFormula = document.getElementById('sim-off-formula');
    const step2Error = document.getElementById('sim-step2-error');
    const appList = document.getElementById('sim-appliances-list');
    const addAppBtn = document.getElementById('sim-add-appliance');
    const clientName = document.getElementById('sim-client-name');
    const clientPhone = document.getElementById('sim-client-phone');
    const clientError = document.getElementById('sim-client-error');
    const devisPreview = document.getElementById('sim-devis-preview');
    const resModeBadge = document.getElementById('sim-res-mode-badge');
    const resKwc = document.getElementById('sim-res-kwc');
    const resKwcLabel = document.getElementById('sim-res-kwc-label');
    const resEnergy = document.getElementById('sim-res-energy');
    const resEnergyLabel = document.getElementById('sim-res-energy-label');
    const resIrrad = document.getElementById('sim-res-irrad');
    const resIrradLabel = document.getElementById('sim-res-irrad-label');
    const resPanels = document.getElementById('sim-res-panels');
    const warnBox = document.getElementById('sim-calibre-warning');
    const waBtn = document.getElementById('sim-whatsapp-btn');
    const step3WaBtn = document.getElementById('sim-step3-wa');
    const copyBtn = document.getElementById('sim-copy-btn');
    const stepBtns = document.querySelectorAll('.sim-step-btn');
    const stepPanels = [
      document.getElementById('sim-step-1'),
      document.getElementById('sim-step-2'),
      document.getElementById('sim-step-3')
    ];

    const i18n = {
      step2OnGrid: @json(__('store.sim_step_2_ongrid')),
      step2OffGrid: @json(__('store.sim_step_2_offgrid')),
      govAnnualHint: @json(__('store.sim_gov_annual_hint')),
      govDailyHint: @json(__('store.sim_gov_daily_hint')),
      calibreOk: @json(__('store.sim_calibre_ok')),
      warn220v: @json(__('store.sim_warn_220v')),
      warnCalibreOnly: @json(__('store.sim_warn_calibre_only')),
      errStep2OnGrid: @json(__('store.sim_step2_err_ongrid')),
      errStep2OffGrid: @json(__('store.sim_step2_err_offgrid')),
      applianceLabel: @json(__('store.sim_appliance')),
      customWLabel: @json(__('store.sim_custom_watts')),
      qtyLabel: @json(__('store.sim_qty')),
      hrsLabel: @json(__('store.sim_hours')),
      whDayLabel: @json(__('store.sim_wh_day')),
      kwcRec: @json(__('store.sim_kwc_rec')),
      rawKwc: @json(__('store.sim_raw_kwc')),
      roundedKwc: @json(__('store.sim_rounded_kwc')),
      annualKwh: @json(__('store.sim_annual_kwh')),
      dailyWh: @json(__('store.sim_daily_wh')),
      irradiation: @json(__('store.sim_irradiation')),
      devisCopied: @json(__('store.sim_devis_copied')),
    };

    let activeMode = 'ongrid';
    let currentStep = 1;
    let lastDevisText = '';
    let calculate = () => {};

    const validateStep2 = () => {
      if (activeMode === 'ongrid') {
        const kwh = Number(ogKwh?.value || 0);
        if (kwh <= 0) {
          if (step2Error) {
            step2Error.textContent = i18n.errStep2OnGrid;
            step2Error.hidden = false;
          }
          ogKwh?.focus();
          return false;
        }
      } else {
        let validRows = 0;
        appList?.querySelectorAll('.sim-appliance-row').forEach((row) => {
          const typeId = row.querySelector('.sim-app-type')?.value;
          const customW = Number(row.querySelector('.sim-app-custom')?.value || 0);
          const qty = Number(row.querySelector('.sim-app-qty')?.value || 0);
          const hrs = Number(row.querySelector('.sim-app-hrs')?.value || 0);
          const item = appliancesCatalog.find((a) => a.id === typeId);
          const watts = typeId === 'custom' ? customW : (item?.watts || 0);
          if (watts > 0 && qty > 0 && hrs > 0) validRows++;
        });
        if (validRows === 0) {
          if (step2Error) {
            step2Error.textContent = i18n.errStep2OffGrid;
            step2Error.hidden = false;
          }
          return false;
        }
      }
      if (step2Error) step2Error.hidden = true;
      return true;
    };

    const goToStep = (step) => {
      const target = Math.max(1, Math.min(3, step));
      if (target === 3 && !validateStep2()) return;
      currentStep = target;
      stepPanels.forEach((p, idx) => {
        if (p) p.hidden = idx + 1 !== currentStep;
      });
      stepBtns.forEach((btn) => {
        const s = Number(btn.dataset.step);
        btn.classList.toggle('is-active', s === currentStep);
        btn.classList.toggle('is-done', s < currentStep);
        btn.setAttribute('aria-selected', String(s === currentStep));
      });
    };

    stepBtns.forEach((btn) => {
      btn.addEventListener('click', () => goToStep(Number(btn.dataset.step)));
    });
    document.getElementById('sim-next-1')?.addEventListener('click', () => goToStep(2));
    document.getElementById('sim-prev-2')?.addEventListener('click', () => goToStep(1));
    document.getElementById('sim-next-2')?.addEventListener('click', () => goToStep(3));
    document.getElementById('sim-prev-3')?.addEventListener('click', () => goToStep(2));

    if (govSelect && appList) {
      governorates.forEach((g) => {
        const label = isFr ? g.fr : g.ar;
        govSelect.add(new Option(label, g.id, false, g.id === 'sousse'));
      });

      const createFieldWrap = (labelText, inputEl, cls) => {
        const wrap = document.createElement('div');
        wrap.className = `sim-app-cell ${cls}`;
        const lbl = document.createElement('span');
        lbl.className = 'sim-app-lbl';
        lbl.textContent = labelText;
        wrap.append(lbl, inputEl);
        return wrap;
      };

      const createApplianceRow = (presetId = 'fridge', qty = 1, hours = 8, customW = 500) => {
        const row = document.createElement('div');
        row.className = 'sim-appliance-row';

        const sel = document.createElement('select');
        sel.className = 'input-control sim-app-type';
        appliancesCatalog.forEach((a) => {
          sel.add(new Option(isFr ? a.fr : a.ar, a.id, false, a.id === presetId));
        });

        const customInput = document.createElement('input');
        customInput.type = 'number';
        customInput.min = '10';
        customInput.step = '10';
        customInput.value = String(customW);
        customInput.className = 'input-control sim-app-custom';
        customInput.placeholder = 'W';

        const qtyInput = document.createElement('input');
        qtyInput.type = 'number';
        qtyInput.min = '1';
        qtyInput.max = '50';
        qtyInput.value = String(qty);
        qtyInput.className = 'input-control sim-app-qty';

        const hrsInput = document.createElement('input');
        hrsInput.type = 'number';
        hrsInput.min = '0.5';
        hrsInput.max = '24';
        hrsInput.step = '0.5';
        hrsInput.value = String(hours);
        hrsInput.className = 'input-control sim-app-hrs';

        const typeWrap = createFieldWrap(i18n.applianceLabel, sel, 'sim-cell-type');
        const customWrap = createFieldWrap(i18n.customWLabel, customInput, 'sim-cell-custom');
        customWrap.hidden = presetId !== 'custom';
        const qtyWrap = createFieldWrap(i18n.qtyLabel, qtyInput, 'sim-cell-qty');
        const hrsWrap = createFieldWrap(i18n.hrsLabel, hrsInput, 'sim-cell-hrs');

        const whWrap = document.createElement('div');
        whWrap.className = 'sim-app-cell sim-cell-wh';
        const whLbl = document.createElement('span');
        whLbl.className = 'sim-app-lbl';
        whLbl.textContent = i18n.whDayLabel;
        const whVal = document.createElement('strong');
        whVal.className = 'sim-app-wh';
        whVal.dir = 'ltr';
        whVal.textContent = '0 Wh';
        whWrap.append(whLbl, whVal);

        const delBtn = document.createElement('button');
        delBtn.type = 'button';
        delBtn.className = 'btn btn-ghost btn-sm sim-app-del';
        delBtn.innerHTML = '✕';
        delBtn.style.color = 'var(--status-danger)';
        delBtn.addEventListener('click', () => {
          if (appList.children.length > 1) {
            row.remove();
            calculate();
          }
        });

        sel.addEventListener('change', () => {
          customWrap.hidden = sel.value !== 'custom';
          calculate();
        });
        [customInput, qtyInput, hrsInput].forEach((el) => el.addEventListener('input', () => calculate()));

        row.append(typeWrap, customWrap, qtyWrap, hrsWrap, whWrap, delBtn);
        appList.appendChild(row);
      };

      // Default notebook example (Sousse: 1 Fridge 8h + 1 Lighting 5h + 1 Clim 12000 4h = 6000 Wh -> 2 kWc)
      createApplianceRow('fridge', 1, 8);
      createApplianceRow('lighting', 1, 5);
      createApplianceRow('clim12', 1, 4);

      addAppBtn?.addEventListener('click', () => {
        createApplianceRow('tv', 1, 4);
        calculate();
      });

      calculate = () => {
        const fmtNum = (n) => new Intl.NumberFormat('fr-FR').format(n);
        const nameVal = clientName?.value.trim() || '—';
        const phoneVal = clientPhone?.value.trim() || '—';
        const gov = governorates.find((g) => g.id === govSelect.value) || governorates[0];
        const govName = isFr ? gov.fr : gov.ar;

        if (resModeBadge) {
          resModeBadge.textContent = activeMode === 'ongrid' ? 'On-Grid · STEG' : 'Off-Grid';
        }
        if (step2Label) {
          step2Label.textContent = activeMode === 'ongrid' ? i18n.step2OnGrid : i18n.step2OffGrid;
        }

        if (activeMode === 'ongrid') {
          if (govHint) govHint.textContent = `${i18n.govAnnualHint} ${fmtNum(gov.annual)} kWh`;
          const kwh = Math.max(0, Number(ogKwh.value || 0));
          const mult = Number(ogPeriod.value || 6);
          const calibre = ogCalibre.value;
          const annualKwh = kwh * mult;
          const kwc = annualKwh / gov.annual;
          const kwcDisplay = (Math.ceil(kwc * 10) / 10).toFixed(1);
          const maxAllowed = calibreMaxKw[calibre] || 6.0;
          const exceeds220v = calibre !== '63' && kwc > 6.0;
          const exceedsCalibre = kwc > maxAllowed;
          const overLimit = exceeds220v || exceedsCalibre;

          const warnMsg = exceeds220v
            ? i18n.warn220v
            : i18n.warnCalibreOnly.replace(':calibre', calibre).replace(':limit', String(maxAllowed));

          if (ogFormula) {
            ogFormula.textContent = `${fmtNum(kwh)} × ${mult} = ${fmtNum(Math.round(annualKwh))} kWh/an  ÷  ${fmtNum(gov.annual)} = ${kwc.toFixed(2)} kWc`;
          }
          if (ogStatus) {
            ogStatus.textContent = overLimit ? warnMsg : `✓ ${i18n.calibreOk}`;
            ogStatus.className = `sim-status-pill ${overLimit ? 'is-warn' : 'is-ok'}`;
          }

          resKwc.textContent = `${kwcDisplay} kWc`;
          if (resKwcLabel) resKwcLabel.textContent = `${i18n.kwcRec} (STEG ${calibre}A)`;
          resEnergy.textContent = `${fmtNum(Math.round(annualKwh))} kWh`;
          resEnergyLabel.textContent = i18n.annualKwh;
          resIrrad.textContent = `${fmtNum(gov.annual)} kWh`;
          resIrradLabel.textContent = i18n.irradiation;
          resPanels.textContent = `${Math.max(1, Math.ceil((Number(kwcDisplay) * 1000) / 550))}`;
          warnBox.hidden = !overLimit;
          warnBox.textContent = warnMsg;

          const periodText = ogPeriod.options[ogPeriod.selectedIndex]?.textContent || '';
          lastDevisText = isFr
            ? `Bonjour Noves Store,\nDemande de Devis Solaire (On-Grid):\n- Gouvernorat: ${govName} (${fmtNum(gov.annual)} kWh)\n- Consommation: ${kwh} kWh (${periodText}) => ${fmtNum(Math.round(annualKwh))} kWh/an\n- Calibre STEG: ${calibre}A\n- Puissance estimée: ${kwcDisplay} kWc\n- Nom: ${nameVal}\n- Téléphone: ${phoneVal}`
            : `مرحباً Noves Store،\nطلب عرض سعر منظومة شمسية (On-Grid):\n- الولاية: ${govName} (${fmtNum(gov.annual)} kWh)\n- الاستهلاك: ${kwh} kWh (${periodText}) => ${fmtNum(Math.round(annualKwh))} kWh/سنة\n- عيار العداد STEG: ${calibre}A\n- القدرة المقترحة: ${kwcDisplay} kWc\n- الاسم: ${nameVal}\n- الهاتف: ${phoneVal}`;
        } else {
          if (govHint) govHint.textContent = `${i18n.govDailyHint} ${gov.daily} h`;
          let totalWh = 0;
          const lines = [];

          appList.querySelectorAll('.sim-appliance-row').forEach((row) => {
            const typeId = row.querySelector('.sim-app-type')?.value;
            const customW = Number(row.querySelector('.sim-app-custom')?.value || 0);
            const qty = Math.max(0, Number(row.querySelector('.sim-app-qty')?.value || 0));
            const hrs = Math.max(0, Number(row.querySelector('.sim-app-hrs')?.value || 0));
            const item = appliancesCatalog.find((a) => a.id === typeId);
            const watts = typeId === 'custom' ? customW : (item?.watts || 0);
            const wh = watts * qty * hrs;
            totalWh += wh;
            const whBadge = row.querySelector('.sim-app-wh');
            if (whBadge) whBadge.textContent = `${fmtNum(Math.round(wh))} Wh`;
            const label = typeId === 'custom' ? `${watts}W` : (isFr ? item.fr : item.ar);
            if (watts > 0 && qty > 0 && hrs > 0) {
              lines.push(`  • ${qty}× ${label} (${hrs}h = ${fmtNum(Math.round(wh))} Wh)`);
            }
          });

          const rawKwc = totalWh / (1000 * gov.daily * 0.70);
          const roundedKwc = totalWh > 0 ? Math.max(0.5, Math.ceil(rawKwc * 2) / 2) : 0;

          if (offFormula) {
            offFormula.textContent = `${fmtNum(Math.round(totalWh))} Wh ÷ (1000 × ${gov.daily} × 0.70) = ${rawKwc.toFixed(2)} kWc  →  ${roundedKwc} kWc`;
          }

          resKwc.textContent = `${roundedKwc} kWc`;
          if (resKwcLabel) resKwcLabel.textContent = `${i18n.roundedKwc} (${i18n.rawKwc}: ${rawKwc.toFixed(2)})`;
          resEnergy.textContent = `${fmtNum(Math.round(totalWh))} Wh`;
          resEnergyLabel.textContent = i18n.dailyWh;
          resIrrad.textContent = `${gov.daily} h`;
          resIrradLabel.textContent = i18n.irradiation;
          resPanels.textContent = `${roundedKwc > 0 ? Math.ceil((roundedKwc * 1000) / 550) : 0}`;
          warnBox.hidden = true;

          lastDevisText = isFr
            ? `Bonjour Noves Store,\nDemande de Devis Solaire (Off-Grid):\n- Gouvernorat: ${govName} (${gov.daily} h)\n- Appareils:\n${lines.join('\n')}\n- Total journalier: ${fmtNum(Math.round(totalWh))} Wh\n- Puissance recommandée: ${roundedKwc} kWc\n- Nom: ${nameVal}\n- Téléphone: ${phoneVal}`
            : `مرحباً Noves Store،\nطلب عرض سعر منظومة شمسية (Off-Grid):\n- الولاية: ${govName} (${gov.daily} ساعة ذروة)\n- قائمة الأجهزة:\n${lines.join('\n')}\n- الإجمالي اليومي: ${fmtNum(Math.round(totalWh))} Wh\n- القدرة المقترحة: ${roundedKwc} kWc\n- الاسم: ${nameVal}\n- الهاتف: ${phoneVal}`;
        }

        if (devisPreview) devisPreview.textContent = lastDevisText;
        if (waBtn) {
          waBtn.href = `https://wa.me/${storeWa}?text=${encodeURIComponent(lastDevisText)}`;
        }
      };

      const switchMode = (mode) => {
        activeMode = mode;
        tabOnGrid?.classList.toggle('is-active', mode === 'ongrid');
        tabOffGrid?.classList.toggle('is-active', mode === 'offgrid');
        tabOnGrid?.setAttribute('aria-checked', String(mode === 'ongrid'));
        tabOffGrid?.setAttribute('aria-checked', String(mode === 'offgrid'));
        if (panelOnGrid) panelOnGrid.hidden = mode !== 'ongrid';
        if (panelOffGrid) panelOffGrid.hidden = mode !== 'offgrid';
        if (step2Error) step2Error.hidden = true;
        calculate();
      };

      const handleWhatsAppSubmit = (e) => {
        if (e) e.preventDefault();
        if (!validateStep2()) {
          goToStep(2);
          return;
        }
        if (!clientName?.value.trim() || !clientPhone?.value.trim()) {
          goToStep(3);
          if (clientError) clientError.hidden = false;
          (!clientName?.value.trim() ? clientName : clientPhone)?.focus();
          return;
        }
        if (clientError) clientError.hidden = true;
        window.open(`https://wa.me/${storeWa}?text=${encodeURIComponent(lastDevisText)}`, '_blank', 'noopener,noreferrer');
      };

      tabOnGrid?.addEventListener('click', () => switchMode('ongrid'));
      tabOffGrid?.addEventListener('click', () => switchMode('offgrid'));
      [govSelect, ogKwh, ogPeriod, ogCalibre, clientName, clientPhone].forEach((el) => {
        el?.addEventListener('input', () => {
          if (step2Error && ogKwh?.value > 0) step2Error.hidden = true;
          if (clientError && clientName?.value.trim() && clientPhone?.value.trim()) {
            clientError.hidden = true;
          }
          calculate();
        });
        el?.addEventListener('change', calculate);
      });

      waBtn?.addEventListener('click', handleWhatsAppSubmit);
      step3WaBtn?.addEventListener('click', handleWhatsAppSubmit);

      copyBtn?.addEventListener('click', async () => {
        try {
          await navigator.clipboard.writeText(lastDevisText);
          const toast = document.getElementById('toast');
          if (toast) {
            toast.textContent = i18n.devisCopied;
            toast.classList.add('is-visible');
            setTimeout(() => toast.classList.remove('is-visible'), 2500);
          }
        } catch (e) {}
      });

      calculate();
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
