@extends('layouts.app')

@section('title', $product->localized_name . ' — Noves Store')

@section('content')
  <section class="section">
    <div class="container">
      <nav class="pd-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('store.index') }}">{{ __('store.home') }}</a>
        <span>/</span>
        <a href="{{ route('store.index', ['category' => $product->category->slug]) }}#catalog">{{ $product->category->localized_name }}</a>
        @if($product->subcategory)
          <span>/</span>
          <a href="{{ route('store.index', ['category' => $product->category->slug, 'sub' => $product->subcategory->slug]) }}#catalog">{{ $product->subcategory->localized_name }}</a>
        @endif
        <span>/</span>
        <strong>{{ $product->localized_name }}</strong>
      </nav>

      <div class="catalog-shell">
        <aside class="floating-cat-sidebar" aria-label="{{ __('store.browse_by_category') }}">
          <h3 class="sidebar-heading">{{ __('store.sections') }}</h3>
          <nav class="sidebar-cat-list">
            <a href="{{ route('store.index') }}#catalog" class="sidebar-cat-link">
              <span class="sidebar-cat-left">
                @include('partials.category-icon', ['slug' => 'all'])
                <span>{{ __('store.all') }}</span>
              </span>
              <span class="sidebar-count">{{ $categories->sum('products_count') }}</span>
            </a>

            @if(($promoCount ?? 0) > 0)
              <a href="{{ route('store.index', ['promo' => 1]) }}#catalog" class="sidebar-cat-link">
                <span class="sidebar-cat-left">
                  <span style="color: #dc2626; font-weight: 800;">%</span>
                  <span>{{ __('store.promotions') }}</span>
                </span>
                <span class="sidebar-count">{{ $promoCount }}</span>
              </a>
            @endif

            @foreach($categories as $cat)
              <a href="{{ route('store.index', ['category' => $cat->slug]) }}#catalog"
                 class="sidebar-cat-link {{ $product->category_id === $cat->id ? 'is-active' : '' }}">
                <span class="sidebar-cat-left">
                  @include('partials.category-icon', ['slug' => $cat->slug])
                  <span>{{ $cat->localized_name }}</span>
                </span>
                <span class="sidebar-count">{{ $cat->products_count }}</span>
              </a>

              @if($cat->children->isNotEmpty() && $product->category_id === $cat->id)
                <div class="sidebar-sublist">
                  <a href="{{ route('store.index', ['category' => $cat->slug]) }}#catalog"
                     class="sidebar-sublink {{ !$product->subcategory_id ? 'is-active' : '' }}">
                    <span>{{ __('store.all') }}</span>
                    <span>{{ $cat->products_count }}</span>
                  </a>
                  @foreach($cat->children as $sub)
                    <a href="{{ route('store.index', ['category' => $cat->slug, 'sub' => $sub->slug]) }}#catalog"
                       class="sidebar-sublink {{ $product->subcategory_id === $sub->id ? 'is-active' : '' }}">
                      <span>{{ $sub->localized_name }}</span>
                      <span>{{ $sub->products_count }}</span>
                    </a>
                  @endforeach
                </div>
              @endif
            @endforeach
          </nav>
        </aside>

        <div class="pd-main">
          <div class="pd-layout">
        @php $galleryImages = $product->allImages(); @endphp
        <div class="pd-gallery">
          <div class="pd-media">
            <div class="product-badges">
              @if($product->isOnPromo())
                <span class="badge badge-promo">-{{ $product->discountPercent() }}%</span>
              @endif
              @if($product->badge_text)
                <span class="badge badge-{{ $product->badge_variant }}">{{ $product->badge_text }}</span>
              @endif
            </div>
            <img id="pd-main-img" src="{{ asset($product->image) }}" alt="{{ $product->localized_name }}" />
          </div>
          @if(count($galleryImages) > 1)
            <div class="pd-thumbs" role="list" aria-label="{{ $product->localized_name }}">
              @foreach($galleryImages as $idx => $imgPath)
                <button type="button" class="pd-thumb {{ $idx === 0 ? 'is-active' : '' }}" data-src="{{ asset($imgPath) }}">
                  <img src="{{ asset($imgPath) }}" alt="" loading="lazy" />
                </button>
              @endforeach
            </div>
          @endif
        </div>

        <div class="pd-info">
          <div class="pd-cat-badges">
            <a href="{{ route('store.index', ['category' => $product->category->slug]) }}#catalog" class="pd-cat-pill">
              @include('partials.category-icon', ['slug' => $product->category->slug])
              <span>{{ $product->category->localized_name }}</span>
            </a>
            @if($product->subcategory)
              <a href="{{ route('store.index', ['category' => $product->category->slug, 'sub' => $product->subcategory->slug]) }}#catalog" class="pd-cat-pill is-sub">
                <span>{{ $product->subcategory->localized_name }}</span>
              </a>
            @endif
            <span class="badge badge-neutral" style="align-self: center;">{{ __('store.sku') }}: {{ $product->sku }}</span>
          </div>
          <h1 class="pd-title">{{ $product->localized_name }}</h1>
          <p style="margin: 0; color: var(--text-secondary);">{{ $product->localized_short_desc }}</p>

          <div class="spec-chips">
            @foreach($product->specs_json as $spec)
              <span class="spec-chip">{{ $spec }}</span>
            @endforeach
          </div>

          <form method="POST" action="{{ route('cart.add') }}" style="display: flex; flex-direction: column; gap: var(--space-4);">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}" />

            <div class="qty-controls" style="min-height: 44px; padding-inline: 0.65rem; align-self: flex-start;">
              <button type="button" id="pd-dec" aria-label="-">−</button>
              <input id="pd-qty" name="quantity" type="number" value="1" min="1" max="99" style="width: 2.5rem; text-align: center; border: none; background: transparent; font-weight: 700;" />
              <button type="button" id="pd-inc" aria-label="+">+</button>
            </div>

            <div class="pd-price-box">
              <span class="pd-price"><bdi dir="ltr">{{ number_format($product->effectivePrice(), 0, '.', ' ') }}</bdi> <span>{{ __('store.currency') }}</span></span>
              @if($product->isOnPromo())
                <del class="price-old" style="font-size: 1.05rem;"><bdi dir="ltr">{{ number_format($product->price, 0, '.', ' ') }}</bdi> <span>{{ __('store.currency') }}</span></del>
                <span class="badge badge-promo">-{{ $product->discountPercent() }}%</span>
              @endif
              <span class="price-unit">{{ $product->localized_unit }}</span>
            </div>

            <div class="pd-actions">
              <button type="submit" class="btn btn-primary" style="flex: 1;">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                  <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                </svg>
                <span>{{ __('store.add_to_cart') }}</span>
              </button>
              <a href="{{ route('store.index') }}#catalog" class="btn btn-secondary">{{ __('store.back_catalog') }}</a>
            </div>
          </form>

          @if($product->document_path)
            <div>
              <a href="{{ route('store.product.document', $product) }}" class="btn btn-secondary" style="width: 100%; border-color: var(--accent-primary);">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                  <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                  <polyline points="7 10 12 15 17 10" />
                  <line x1="12" y1="15" x2="12" y2="3" />
                </svg>
                <span>{{ __('store.download_pdf') }}</span>
              </a>
            </div>
          @endif
        </div>
      </div>

      @if($product->localized_description)
        <section class="pd-specs-section">
          <h2>{{ __('store.rich_desc_title') }}</h2>
          <div class="pd-rich-desc">
            {!! $product->localized_description !!}
          </div>
        </section>
      @endif

      <section class="pd-specs-section">
        <h2>{{ __('store.specs_title') }}</h2>
        <div class="pd-specs-table">
          @foreach($product->details_json as $key => $val)
            <div class="pd-spec-row">
              <span>{{ $key }}</span>
              <strong>{{ $val }}</strong>
            </div>
          @endforeach
        </div>
      </section>

      <section class="pd-related-section">
        <div class="section-header">
          <div>
            <h2>{{ __('store.related_title') }}</h2>
            <p class="section-subtitle">{{ __('store.related_sub') }}</p>
          </div>
          <a href="{{ route('store.index') }}#catalog" class="btn btn-secondary btn-sm">{{ __('store.back_catalog') }}</a>
        </div>

        <div class="product-grid">
          @foreach($related as $rel)
            <div class="product-card-wrapper">
              <article class="product-card">
                <a href="{{ route('store.product', $rel) }}" class="product-media">
                  @if($rel->badge_text)
                    <div class="product-badges"><span class="badge badge-{{ $rel->badge_variant }}">{{ $rel->badge_text }}</span></div>
                  @endif
                  <img src="{{ asset($rel->image) }}" alt="{{ $rel->localized_name }}" loading="lazy" />
                </a>
                <div class="product-body">
                  <span class="product-category">{{ $rel->category->localized_name }} · {{ $rel->sku }}</span>
                  <h3 class="product-title"><a href="{{ route('store.product', $rel) }}">{{ $rel->localized_name }}</a></h3>
                  <div class="product-footer">
                    <div class="price-block">
                      <span class="price-current"><bdi dir="ltr">{{ number_format($rel->effectivePrice(), 0, '.', ' ') }}</bdi> <span>{{ __('store.currency') }}</span></span>
                      <span class="price-unit">{{ $rel->localized_unit }}</span>
                    </div>
                    <div class="card-actions">
                      <a href="{{ route('store.product', $rel) }}" class="btn btn-secondary btn-sm">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                          <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                        </svg>
                        <span>{{ __('store.details') }}</span>
                      </a>
                      <form method="POST" action="{{ route('cart.add') }}">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $rel->id }}" />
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
          @endforeach
        </div>
      </section>

      <section class="pd-related-section">
        <div class="section-header">
          <div>
            <h2>{{ __('store.explore_categories') }}</h2>
          </div>
        </div>
        <div class="cat-hub-grid">
          @foreach($categories as $cat)
            <a href="{{ route('store.index', ['category' => $cat->slug]) }}#catalog"
               class="cat-hub-card" aria-pressed="{{ $product->category_id === $cat->id ? 'true' : 'false' }}">
              <span class="cat-hub-icon">@include('partials.category-icon', ['slug' => $cat->slug])</span>
              <span class="cat-hub-meta">
                <strong>{{ $cat->localized_name }}</strong>
                <span>{{ $cat->products_count }} {{ __('store.products_word') }}</span>
              </span>
            </a>
          @endforeach
        </div>
      </section>
        </div>
      </div>
    </div>
  </section>
@endsection

@push('scripts')
<script>
  (() => {
    const qtyInput = document.getElementById('pd-qty');
    document.getElementById('pd-dec')?.addEventListener('click', () => {
      if (qtyInput && Number(qtyInput.value) > 1) qtyInput.value = String(Number(qtyInput.value) - 1);
    });
    document.getElementById('pd-inc')?.addEventListener('click', () => {
      if (qtyInput) qtyInput.value = String(Number(qtyInput.value) + 1);
    });

    const mainImg = document.getElementById('pd-main-img');
    const mediaBox = mainImg?.closest('.pd-media');
    const thumbs = document.querySelectorAll('.pd-thumb');
    thumbs.forEach((btn) => {
      btn.addEventListener('click', () => {
        if (mainImg && btn.dataset.src) {
          mainImg.src = btn.dataset.src;
          thumbs.forEach((t) => t.classList.remove('is-active'));
          btn.classList.add('is-active');
        }
      });
    });

    if (mediaBox && mainImg) {
      const updateOrigin = (e) => {
        const rect = mediaBox.getBoundingClientRect();
        const x = Math.max(0, Math.min(100, ((e.clientX - rect.left) / rect.width) * 100));
        const y = Math.max(0, Math.min(100, ((e.clientY - rect.top) / rect.height) * 100));
        mainImg.style.transformOrigin = `${x.toFixed(1)}% ${y.toFixed(1)}%`;
      };

      mediaBox.addEventListener('mouseenter', (e) => {
        mediaBox.classList.add('is-zoomed');
        updateOrigin(e);
      });

      mediaBox.addEventListener('mousemove', updateOrigin);

      mediaBox.addEventListener('mouseleave', () => {
        mediaBox.classList.remove('is-zoomed');
        mainImg.style.transformOrigin = 'center center';
      });
    }
  })();
</script>
@endpush
