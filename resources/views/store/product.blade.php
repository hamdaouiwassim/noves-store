@extends('layouts.app')

@section('title', $product->name_ar . ' — نوفيس ستور')

@section('content')
  <section class="section">
    <div class="container">
      <nav class="pd-breadcrumb" aria-label="مسار التنقل">
        <a href="{{ route('store.index') }}">الرئيسية</a>
        <span>/</span>
        <a href="{{ route('store.index', ['category' => $product->category->slug]) }}#catalog">{{ $product->category->name_ar }}</a>
        <span>/</span>
        <strong>{{ $product->name_ar }}</strong>
      </nav>

      <div class="pd-layout">
        <div class="pd-media">
          @if($product->badge_text)
            <div class="product-badges"><span class="badge badge-{{ $product->badge_variant }}">{{ $product->badge_text }}</span></div>
          @endif
          <img src="{{ asset($product->image) }}" alt="{{ $product->name_ar }}" />
        </div>

        <div class="pd-info">
          <span class="product-category">{{ $product->category->name_ar }} · المرجع: {{ $product->sku }}</span>
          <h1 class="pd-title">{{ $product->name_ar }}</h1>
          <p style="margin: 0; color: var(--text-secondary);">{{ $product->short_desc_ar }}</p>

          <div class="spec-chips">
            @foreach($product->specs_json as $spec)
              <span class="spec-chip">{{ $spec }}</span>
            @endforeach
          </div>

          <div class="pd-price-box">
            <span class="pd-price">{{ number_format($product->price, 0, '.', ' ') }} د.ت</span>
            <span class="price-unit">{{ $product->unit_ar }}</span>
          </div>

          <form method="POST" action="{{ route('cart.add') }}" class="pd-actions">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}" />
            <div class="qty-controls" style="min-height: 44px; padding-inline: 0.65rem;">
              <button type="button" id="pd-dec" aria-label="إنقاص الكمية">−</button>
              <input id="pd-qty" name="quantity" type="number" value="1" min="1" max="99" style="width: 2.5rem; text-align: center; border: none; background: transparent; font-weight: 700;" />
              <button type="button" id="pd-inc" aria-label="زيادة الكمية">+</button>
            </div>
            <button type="submit" class="btn btn-primary" style="flex: 1;">أضف إلى السلة</button>
            <a href="{{ route('store.index') }}#catalog" class="btn btn-secondary">العودة للكتالوج</a>
          </form>
        </div>
      </div>

      @if($product->description_ar)
        <section class="pd-specs-section">
          <h2>وصف المنتج المفصل</h2>
          <div class="pd-rich-desc">
            {!! $product->description_ar !!}
          </div>
        </section>
      @endif

      <section class="pd-specs-section">
        <h2>المواصفات التقنية الكاملة</h2>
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
            <h2>منتجات ذات صلة</h2>
            <p class="section-subtitle">تجهيزات أخرى من نفس الفئة قد تهمك.</p>
          </div>
          <a href="{{ route('store.index') }}#catalog" class="btn btn-secondary btn-sm">العودة إلى الكتالوج</a>
        </div>

        <div class="product-grid">
          @foreach($related as $rel)
            <div class="product-card-wrapper">
              <article class="product-card">
                <a href="{{ route('store.product', $rel) }}" class="product-media">
                  @if($rel->badge_text)
                    <div class="product-badges"><span class="badge badge-{{ $rel->badge_variant }}">{{ $rel->badge_text }}</span></div>
                  @endif
                  <img src="{{ asset($rel->image) }}" alt="{{ $rel->name_ar }}" loading="lazy" />
                </a>
                <div class="product-body">
                  <span class="product-category">{{ $rel->category->name_ar }} · {{ $rel->sku }}</span>
                  <h3 class="product-title"><a href="{{ route('store.product', $rel) }}">{{ $rel->name_ar }}</a></h3>
                  <div class="product-footer">
                    <div class="price-block">
                      <span class="price-current">{{ number_format($rel->price, 0, '.', ' ') }} د.ت</span>
                      <span class="price-unit">{{ $rel->unit_ar }}</span>
                    </div>
                    <div class="card-actions">
                      <a href="{{ route('store.product', $rel) }}" class="btn btn-secondary btn-sm">التفاصيل</a>
                      <form method="POST" action="{{ route('cart.add') }}">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $rel->id }}" />
                        <button type="submit" class="btn btn-primary btn-sm">أضف إلى السلة</button>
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
