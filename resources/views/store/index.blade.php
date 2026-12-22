@extends('layouts.app')

@section('content')
  <!-- القسم الرئيسي -->
  <section class="hero">
    <div class="container hero-grid">
      <div>
        <span class="hero-eyebrow">الطاقة الشمسية · الأمن · المنزل الذكي · الشبكات</span>
        <h1>تجهيزات كهربائية وشمسية وأنظمة ذكية عالية الأداء</h1>
        <p>
          اطلب كافة مستلزماتك المهنية بالدينار التونسي: منظومات الطاقة الشمسية المتكاملة، أنظمة الإنذار، كاميرات المراقبة، الصوتيات، محركات البوابات، المنزل الذكي، الإضاءة والشبكات.
        </p>
        <ul class="hero-checklist">
          <li>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12" /></svg>
            الطاقة الشمسية والبطاريات
          </li>
          <li>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12" /></svg>
            الإنذار وكاميرات المراقبة
          </li>
          <li>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12" /></svg>
            المنزل الذكي، البوابات والإضاءة
          </li>
          <li>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12" /></svg>
            الشبكات والأنظمة الصوتية
          </li>
        </ul>
        <div class="hero-ctas">
          <a href="#catalog" class="btn btn-primary">تصفح الكتالوج</a>
          <a href="#estimator" class="btn btn-secondary">حاسبة الطاقة الشمسية</a>
        </div>
      </div>

      <aside class="hero-panel-card" aria-label="الوصول السريع حسب الفئة">
        <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.5rem;">
          <strong style="font-size: 0.95rem;">منظومة Noves Electric</strong>
          <span class="badge badge-eco">8 مجالات · د.ت</span>
        </div>
        <div class="hero-domain-grid">
          <a href="{{ route('store.index', ['category' => 'photovoltaique']) }}#catalog" class="domain-tile">
            <span class="domain-tag">01</span>
            <strong>الطاقة الشمسية</strong>
            <small>ألواح، عاكسات، بطاريات، كابلات</small>
          </a>
          <a href="{{ route('store.index', ['category' => 'alarme']) }}#catalog" class="domain-tile">
            <span class="domain-tag">02</span>
            <strong>الإنذار والكاميرات</strong>
            <small>حماية لاسلكية 4G وكاميرات 4K</small>
          </a>
          <a href="{{ route('store.index', ['category' => 'domotique']) }}#catalog" class="domain-tile">
            <span class="domain-tag">03</span>
            <strong>المنزل الذكي والبوابات</strong>
            <small>أتمتة Zigbee ومحركات</small>
          </a>
          <a href="{{ route('store.index', ['category' => 'reseau']) }}#catalog" class="domain-tile">
            <span class="domain-tag">04</span>
            <strong>الشبكات والصوتيات</strong>
            <small>مبدلات PoE+، كابلات Cat6A</small>
          </a>
        </div>
      </aside>
    </div>
  </section>

  <!-- مجالات الخبرة (Bento Mosaic) -->
  <section id="solutions" class="section" style="padding-bottom: 0;">
    <div class="container">
      <div class="section-header">
        <div>
          <h2>مجالات تخصصنا الهندسي</h2>
          <p class="section-subtitle">تجهيزات معتمدة ومرافقة تقنية شاملة للأفراد والشركات والمركبين.</p>
        </div>
      </div>

      <div class="bento-solutions">
        <article class="solution-card solution-featured">
          <div>
            <span class="badge badge-solar" style="margin-bottom: 0.75rem;">قسم الطاقة</span>
            <h3>الطاقة الشمسية والتخزين</h3>
            <p>منظومات شمسية متكاملة: ألواح أحادية البلورة N-Type، عاكسات هجينة، بطاريات LiFePO4، كابلات شمسية وأجهزة الحماية الكهربائية.</p>
          </div>
          <div class="sub-chip-preview">
            <span>العاكس الكهربائي</span>
            <span>الألواح الشمسية</span>
            <span>البطاريات</span>
            <span>الكابلات</span>
            <span>أجهزة الحماية</span>
            <span>الملحقات</span>
          </div>
        </article>

        <article class="solution-card">
          <h3>الإنذار والكاميرات</h3>
          <p>أجهزة إنذار لاسلكية GSM/Wi-Fi وكاميرات مراقبة IP بدقة 4K مع الرؤية الليلية.</p>
        </article>

        <article class="solution-card">
          <h3>المنزل الذكي والبوابات</h3>
          <p>أتمتة المداخل والمحركات الآلية والتحكم الذكي في تجهيزات المنزل عن بُعد.</p>
        </article>

        <article class="solution-card">
          <h3>الإضاءة الاحترافية</h3>
          <p>كشافات LED معمارية وإضاءة خارجية مقاومة للعوامل الجوية بمعيار IP66.</p>
        </article>

        <article class="solution-card">
          <h3>الشبكات والصوتيات</h3>
          <p>مبدلات شبكة PoE+ قابلة للإدارة، كابلات Cat6A وأنظمة صوتية احترافية.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- شريط عرض المنتجات التلقائي -->
  <section id="featured-carousel" class="section" style="padding-bottom: 0;">
    <div class="container">
      <div class="section-header">
        <div>
          <h2>مختاراتنا المميزة</h2>
          <p class="section-subtitle">أحدث تجهيزات الطاقة الشمسية، الأمن، المنزل الذكي والشبكات المتوفرة للشحن الفوري.</p>
        </div>
        <div class="carousel-controls">
          <button type="button" id="carousel-prev" class="btn btn-secondary btn-icon" aria-label="المنتجات السابقة">›</button>
          <button type="button" id="carousel-next" class="btn btn-secondary btn-icon" aria-label="المنتجات التالية">‹</button>
        </div>
      </div>

      <div id="carousel-track" class="carousel-track" aria-label="شريط المنتجات المميزة">
        @foreach($featuredProducts as $item)
          <article class="carousel-card">
            <a href="{{ route('store.product', $item) }}" class="product-media">
              @if($item->badge_text)
                <div class="product-badges"><span class="badge badge-{{ $item->badge_variant }}">{{ $item->badge_text }}</span></div>
              @endif
              <img src="{{ asset($item->image) }}" alt="{{ $item->name_ar }}" loading="lazy" />
            </a>
            <div class="product-body">
              <span class="product-category">{{ $item->category->name_ar }} · {{ $item->sku }}</span>
              <h3 class="product-title"><a href="{{ route('store.product', $item) }}">{{ $item->name_ar }}</a></h3>
              <div class="product-footer">
                <div class="price-block">
                  <span class="price-current">{{ number_format($item->price, 0, '.', ' ') }} د.ت</span>
                  <span class="price-unit">{{ $item->unit_ar }}</span>
                </div>
                <div class="card-actions">
                  <a href="{{ route('store.product', $item) }}" class="btn btn-secondary btn-sm">التفاصيل</a>
                  <form method="POST" action="{{ route('cart.add') }}">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $item->id }}" />
                    <button type="submit" class="btn btn-primary btn-sm">أضف إلى السلة</button>
                  </form>
                </div>
              </div>
            </div>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  <!-- كتالوج المنتجات -->
  <section id="catalog" class="section">
    <div class="container">
      <div class="section-header">
        <div>
          <h2>كتالوج Noves Electric</h2>
          <p class="section-subtitle">اختر الفئة الرئيسية ثم حدّد الفئة الفرعية للوصول السريع إلى المنتج المطلوب.</p>
        </div>
        <span class="badge badge-neutral">{{ $products->count() }} {{ $products->count() <= 1 ? 'منتج' : 'منتجات' }}</span>
      </div>

      <div class="catalog-toolbar">
        <div class="filter-pills" role="group" aria-label="تصفية المنتجات حسب الفئة">
          <a href="{{ route('store.index', ['q' => $search, 'sort' => $sort]) }}#catalog"
             class="filter-pill" aria-pressed="{{ $activeCategorySlug === 'all' ? 'true' : 'false' }}">الكل</a>
          @foreach($categories as $cat)
            <a href="{{ route('store.index', ['category' => $cat->slug, 'q' => $search, 'sort' => $sort]) }}#catalog"
               class="filter-pill" aria-pressed="{{ $activeCategorySlug === $cat->slug ? 'true' : 'false' }}">
              {{ $cat->name_ar }}
            </a>
          @endforeach
        </div>

        <form method="GET" action="{{ route('store.index') }}#catalog" class="search-sort-group">
          <input type="hidden" name="category" value="{{ $activeCategorySlug }}" />
          <input type="hidden" name="sub" value="{{ $activeSubSlug }}" />
          <input name="q" type="search" value="{{ $search }}" class="input-control" placeholder="ابحث عن منتج أو مرجع…" />
          <select name="sort" class="input-control" onchange="this.form.submit()">
            <option value="featured" @selected($sort === 'featured')>الترتيب: المميزة</option>
            <option value="price-asc" @selected($sort === 'price-asc')>السعر: من الأقل للأعلى</option>
            <option value="price-desc" @selected($sort === 'price-desc')>السعر: من الأعلى للأقل</option>
            <option value="alpha" @selected($sort === 'alpha')>الاسم: أ–ي</option>
          </select>
          <button type="submit" class="btn btn-secondary btn-sm">بحث</button>
        </form>
      </div>

      @if($activeCategory && $activeCategory->children->isNotEmpty())
        <div class="subcategory-bar">
          <a href="{{ route('store.index', ['category' => $activeCategory->slug, 'q' => $search, 'sort' => $sort]) }}#catalog"
             class="sub-pill" aria-pressed="{{ $activeSubSlug === 'all' ? 'true' : 'false' }}">
            الكل ({{ $activeCategory->name_ar }})
          </a>
          @foreach($activeCategory->children as $sub)
            <a href="{{ route('store.index', ['category' => $activeCategory->slug, 'sub' => $sub->slug, 'q' => $search, 'sort' => $sort]) }}#catalog"
               class="sub-pill" aria-pressed="{{ $activeSubSlug === $sub->slug ? 'true' : 'false' }}">
              {{ $sub->name_ar }}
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
                <img src="{{ asset($product->image) }}" alt="{{ $product->name_ar }}" loading="lazy" />
              </a>
              <div class="product-body">
                <span class="product-category">{{ $product->category->name_ar }} · {{ $product->sku }}</span>
                <h3 class="product-title"><a href="{{ route('store.product', $product) }}">{{ $product->name_ar }}</a></h3>
                <p class="product-desc">{{ $product->short_desc_ar }}</p>
                <div class="spec-chips">
                  @foreach($product->specs_json as $spec)
                    <span class="spec-chip">{{ $spec }}</span>
                  @endforeach
                </div>
                <div class="product-footer">
                  <div class="price-block">
                    <span class="price-current">{{ number_format($product->price, 0, '.', ' ') }} د.ت</span>
                    <span class="price-unit">{{ $product->unit_ar }}</span>
                  </div>
                  <div class="card-actions">
                    <a href="{{ route('store.product', $product) }}" class="btn btn-secondary btn-sm">التفاصيل</a>
                    <form method="POST" action="{{ route('cart.add') }}">
                      @csrf
                      <input type="hidden" name="product_id" value="{{ $product->id }}" />
                      <button type="submit" class="btn btn-primary btn-sm">أضف إلى السلة</button>
                    </form>
                  </div>
                </div>
              </div>
            </article>
          </div>
        @empty
          <div style="grid-column: 1 / -1; text-align: center; padding: 3rem 1rem; background: var(--bg-surface); border: 1px dashed var(--border-strong); border-radius: var(--radius-lg);">
            <p style="margin: 0 0 1rem; color: var(--text-secondary);">لا توجد منتجات مطابقة لخيارات البحث الحالية.</p>
            <a href="{{ route('store.index') }}#catalog" class="btn btn-secondary btn-sm">إعادة ضبط التصفية</a>
          </div>
        @endforelse
      </div>
    </div>
  </section>

  <!-- حاسبة الطاقة الشمسية -->
  <section id="estimator" class="section" style="padding-top: 0;">
    <div class="container">
      <div class="estimator-card">
        <div class="estimator-controls">
          <div>
            <h2 style="margin: 0 0 0.4rem;">حاسبة تقدير المنظومة الشمسية</h2>
            <p class="section-subtitle">قدّر القدرة الشمسية وسعة البطاريات المناسبة لاستهلاكك الكهربائي اليومي.</p>
          </div>
          <div class="field-group">
            <label for="daily-kwh">
              <span>الاستهلاك الكهربائي اليومي</span>
              <strong id="daily-kwh-value">18 ك.و.س/يوم</strong>
            </label>
            <input id="daily-kwh" type="range" min="5" max="60" value="18" step="1" />
          </div>
          <div class="field-group">
            <label for="sun-hours">
              <span>ساعات ذروة الإشعاع الشمسي</span>
              <strong id="sun-hours-value">4.5 س/يوم</strong>
            </label>
            <input id="sun-hours" type="range" min="2.5" max="7" value="4.5" step="0.5" />
          </div>
          <div class="field-group">
            <label for="backup-days"><span>مدة الاستقلالية المطلوبة للبطارية</span></label>
            <select id="backup-days" class="input-control">
              <option value="0.5">تغطية المساء (نصف يوم)</option>
              <option value="1" selected>استقلالية ليلية كاملة (يوم واحد)</option>
              <option value="2">موقع معزول / احتياطي ممتد (يومان)</option>
            </select>
          </div>
        </div>

        <div class="estimator-result">
          <span class="badge badge-solar">المواصفات المقترحة</span>
          <div class="estimator-metrics">
            <div class="metric-box"><strong id="est-array-kw">5.0 kWc</strong><span>قدرة الحقل الشمسي</span></div>
            <div class="metric-box"><strong id="est-panel-count">9 ألواح</strong><span>على أساس ألواح 550 واط</span></div>
            <div class="metric-box"><strong id="est-battery-kwh">20 kWh</strong><span>سعة بطاريات LiFePO4</span></div>
            <div class="metric-box"><strong id="est-savings">1 051 د.ت/سنة</strong><span>التوفير السنوي المقدر</span></div>
          </div>
          <a href="{{ route('store.index', ['category' => 'photovoltaique']) }}#catalog" class="btn btn-primary" style="width: 100%;">
            عرض تجهيزات الطاقة الشمسية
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
    if (dailyInput && sunInput && backupSelect) {
      const updateEst = () => {
        const d = Number(dailyInput.value);
        const s = Number(sunInput.value);
        const b = Number(backupSelect.value);
        document.getElementById('daily-kwh-value').textContent = `${d} ك.و.س/يوم`;
        document.getElementById('sun-hours-value').textContent = `${s} س/يوم`;
        const kw = (d / (s * 0.8)).toFixed(1);
        document.getElementById('est-array-kw').textContent = `${kw} kWc`;
        document.getElementById('est-panel-count').textContent = `${Math.ceil((Number(kw) * 1000) / 550)} ألواح`;
        document.getElementById('est-battery-kwh').textContent = `${Math.ceil((d * b) / 0.85 / 5) * 5} kWh`;
        document.getElementById('est-savings').textContent = `${new Intl.NumberFormat('fr-FR').format(Math.round(d * 365 * 0.16))} د.ت/سنة`;
      };
      dailyInput.addEventListener('input', updateEst);
      sunInput.addEventListener('input', updateEst);
      backupSelect.addEventListener('change', updateEst);
      updateEst();
    }
  })();
</script>
@endpush
