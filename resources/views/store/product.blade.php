@extends('layouts.app')

@section('title', $product->localized_name . ' — Noves Store')

@section('content')
  <section class="section">
    <div class="container">
      <nav class="pd-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('store.index') }}">{{ __('store.home') }}</a>
        <span>/</span>
        <a href="{{ route('store.index', ['category' => $product->category->slug]) }}#catalog">{{ $product->category->localized_name }}</a>
        <span>/</span>
        <strong>{{ $product->localized_name }}</strong>
      </nav>

      <div class="pd-layout">
        <div class="pd-media">
          @if($product->badge_text)
            <div class="product-badges"><span class="badge badge-{{ $product->badge_variant }}">{{ $product->badge_text }}</span></div>
          @endif
          <img src="{{ asset($product->image) }}" alt="{{ $product->localized_name }}" />
        </div>

        <div class="pd-info">
          <span class="product-category">{{ $product->category->localized_name }} · {{ __('store.sku') }}: {{ $product->sku }}</span>
          <h1 class="pd-title">{{ $product->localized_name }}</h1>
          <p style="margin: 0; color: var(--text-secondary);">{{ $product->localized_short_desc }}</p>

          <div class="spec-chips">
            @foreach($product->specs_json as $spec)
              <span class="spec-chip">{{ $spec }}</span>
            @endforeach
          </div>

          <div class="pd-price-box">
            <span class="pd-price">{{ number_format($product->price, 0, '.', ' ') }} {{ __('store.currency') }}</span>
            <span class="price-unit">{{ $product->localized_unit }}</span>
          </div>

          <form method="POST" action="{{ route('cart.add') }}" class="pd-actions">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}" />
            <div class="qty-controls" style="min-height: 44px; padding-inline: 0.65rem;">
              <button type="button" id="pd-dec" aria-label="-">−</button>
              <input id="pd-qty" name="quantity" type="number" value="1" min="1" max="99" style="width: 2.5rem; text-align: center; border: none; background: transparent; font-weight: 700;" />
              <button type="button" id="pd-inc" aria-label="+">+</button>
            </div>
            <button type="submit" class="btn btn-primary" style="flex: 1;">{{ __('store.add_to_cart') }}</button>
            <a href="{{ route('store.index') }}#catalog" class="btn btn-secondary">{{ __('store.back_catalog') }}</a>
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
                      <span class="price-current">{{ number_format($rel->price, 0, '.', ' ') }} {{ __('store.currency') }}</span>
                      <span class="price-unit">{{ $rel->localized_unit }}</span>
                    </div>
                    <div class="card-actions">
                      <a href="{{ route('store.product', $rel) }}" class="btn btn-secondary btn-sm">{{ __('store.details') }}</a>
                      <form method="POST" action="{{ route('cart.add') }}">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $rel->id }}" />
                        <button type="submit" class="btn btn-primary btn-sm">{{ __('store.add_to_cart') }}</button>
                      </form>
                    </div>
                  </div>
                </div>
              </article>
            </div>
          @endforeach
        </div>
      </section>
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
  })();
</script>
@endpush
