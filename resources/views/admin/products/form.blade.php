@extends('layouts.admin')

@section('heading', $product->exists ? 'تعديل المنتج: ' . $product->name_ar : 'إضافة منتج جديد')

@section('actions')
  <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
    @if($product->exists)
      <a href="{{ route('store.product', $product) }}" target="_blank" rel="noopener" class="btn btn-secondary btn-sm">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
        <span>معاينة في المتجر</span>
      </a>
    @endif
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-sm">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
      <span>العودة</span>
    </a>
  </div>
@endsection

@section('content')
  @php
    $specsText = old('specs_text', implode(', ', $product->specs_json ?? []));
    $detailsText = old('details_text', collect($product->details_json ?? [])->map(fn($v, $k) => "$k: $v")->implode("\n"));
    $initialImage = old('image_path', $product->image) ?: 'images/products/placeholder.jpg';
  @endphp

  <style>
    .admin-product-layout { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.5rem; align-items: start; }
    @media (min-width: 1120px) { .admin-product-layout { grid-template-columns: minmax(0, 1fr) 320px; } }
    .admin-preview-sticky { position: sticky; top: 1.5rem; }
  </style>

  <div class="admin-product-layout">
  <div class="admin-card">
    <form method="POST" enctype="multipart/form-data"
          action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
          class="order-form">
      @csrf
      @if($product->exists) @method('PUT') @endif

      <div class="form-row-2">
        <div class="field-group">
          <label for="name_ar">اسم المنتج (بالعربية) *</label>
          <input id="name_ar" name="name_ar" type="text" required value="{{ old('name_ar', $product->name_ar) }}" class="input-control" />
        </div>
        <div class="field-group">
          <label for="sku">رمز المنتج (SKU) *</label>
          <input id="sku" name="sku" type="text" required value="{{ old('sku', $product->sku) }}" class="input-control" placeholder="NV-PV600" />
        </div>
      </div>

      <div class="form-row-2">
        <div class="field-group">
          <label for="category_id">الفئة الرئيسية *</label>
          <select id="category_id" name="category_id" required class="input-control">
            @foreach($mainCategories as $cat)
              <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>{{ $cat->name_ar }}</option>
            @endforeach
          </select>
        </div>
        <div class="field-group">
          <label for="subcategory_id">الفئة الفرعية (اختياري)</label>
          <select id="subcategory_id" name="subcategory_id" class="input-control">
            <option value="">— بدون فئة فرعية —</option>
            @foreach($mainCategories as $cat)
              @foreach($cat->children as $sub)
                <option value="{{ $sub->id }}" data-parent="{{ $cat->id }}" @selected(old('subcategory_id', $product->subcategory_id) == $sub->id)>
                  {{ $cat->name_ar }} ← {{ $sub->name_ar }}
                </option>
              @endforeach
            @endforeach
          </select>
        </div>
      </div>

      <div class="form-row-2">
        <div class="field-group">
          <label for="price">السعر الأصلي (د.ت) *</label>
          <input id="price" name="price" type="number" min="1" required value="{{ old('price', $product->price) }}" class="input-control" />
        </div>
        <div class="field-group">
          <label for="promo_price">سعر التخفيض / العرض (د.ت - اختياري)</label>
          <input id="promo_price" name="promo_price" type="number" min="1" value="{{ old('promo_price', $product->promo_price) }}" class="input-control" placeholder="أقل من السعر الأصلي" />
        </div>
      </div>

      <div class="field-group">
        <label for="unit_ar">الوحدة *</label>
        <input id="unit_ar" name="unit_ar" type="text" required value="{{ old('unit_ar', $product->unit_ar) }}" class="input-control" placeholder="للوحدة / للوح الواحد" />
      </div>

      <div class="form-row-2">
        <div class="field-group">
          <label for="stock">الكمية في المخزون *</label>
          <input id="stock" name="stock" type="number" min="0" required value="{{ old('stock', $product->stock) }}" class="input-control" />
        </div>
        <div class="field-group">
          <label for="badge_text">شارة العرض (اختياري)</label>
          <div style="display: flex; gap: 0.5rem;">
            <input id="badge_text" name="badge_text" type="text" value="{{ old('badge_text', $product->badge_text) }}" class="input-control" placeholder="الأكثر مبيعاً" style="flex:1;" />
            <select name="badge_variant" class="input-control" style="min-width: 110px;">
              <option value="solar" @selected(old('badge_variant', $product->badge_variant) === 'solar')>أخضر/أصفر</option>
              <option value="eco" @selected(old('badge_variant', $product->badge_variant) === 'eco')>أزرق</option>
              <option value="neutral" @selected(old('badge_variant', $product->badge_variant) === 'neutral')>محايد</option>
            </select>
          </div>
        </div>
      </div>

      <div class="field-group">
        <label for="image_file">صورة المنتج (JPG/PNG — اسحب وأفلت أو انقر للاختيار)</label>
        <input id="image_file" name="image_file" type="file" accept="image/*" hidden />
        <div id="image-dropzone" class="dropzone noves-dropzone">
          <div class="dz-message" data-dz-message>
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
            <span>اسحب وأفلت صورة المنتج هنا أو انقر للاختيار</span>
            <small>JPG, PNG, WEBP — حد أقصى 4MB</small>
          </div>
        </div>
      </div>

      <div class="field-group">
        <label for="image_path">أو مسار صورة حالي</label>
        <input id="image_path" name="image_path" type="text" value="{{ old('image_path', $product->image) }}" class="input-control" />
      </div>

      <div class="field-group">
        <label for="gallery_files">صور إضافية للمنتج (معرض الصور — اختياري، حتى 10 صور)</label>
        <input id="gallery_files" name="gallery_files[]" type="file" accept="image/*" multiple hidden />
        <div id="gallery-dropzone" class="dropzone noves-dropzone">
          <div class="dz-message" data-dz-message>
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
            <span>اسحب وأفلت صور المعرض هنا أو انقر لاختيار عدة صور</span>
            <small>JPG, PNG, WEBP — حتى 10 صور (4MB لكل صورة)</small>
          </div>
        </div>
        @if(!empty($product->gallery_json))
          <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(92px, 1fr)); gap: 0.65rem; margin-top: 0.75rem;">
            @foreach($product->gallery_json as $gPath)
              <label style="display: flex; flex-direction: column; align-items: center; gap: 0.35rem; padding: 0.4rem; border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); background: var(--bg-page); cursor: pointer;">
                <img src="{{ asset($gPath) }}" alt="" style="width: 100%; height: 64px; object-fit: cover; border-radius: 4px;" />
                <span style="display: inline-flex; align-items: center; gap: 0.25rem; font-size: 0.74rem; color: var(--status-danger);">
                  <input type="checkbox" name="remove_gallery[]" value="{{ $gPath }}" /> حذف
                </span>
              </label>
            @endforeach
          </div>
        @endif
      </div>

      <div class="field-group">
        <label for="document_file">ملف البطاقة التقنية / الوثيقة التفصيلية (PDF اختياري، حد أقصى 10MB)</label>
        <input id="document_file" name="document_file" type="file" accept="application/pdf,.pdf" hidden />
        <div id="pdf-dropzone" class="dropzone noves-dropzone">
          <div class="dz-message" data-dz-message>
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><polyline points="9 15 12 12 15 15"/></svg>
            <span>اسحب وأفلت ملف PDF هنا أو انقر للاختيار</span>
            <small>ملف PDF فقط — حد أقصى 10MB</small>
          </div>
        </div>
        @if($product->document_path)
          <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 1rem; margin-top: 0.4rem; font-size: 0.85rem;">
            <a href="{{ route('store.product.document', $product) }}" style="color: var(--accent-primary-hover); text-decoration: underline; display: inline-flex; align-items: center; gap: 0.35rem;">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
              <span>تحميل الملف الحالي (PDF)</span>
            </a>
            <label style="display: inline-flex; align-items: center; gap: 0.35rem; color: var(--status-danger);">
              <input type="checkbox" name="remove_document" value="1" /> حذف الملف الحالي
            </label>
          </div>
        @endif
      </div>

      <div class="field-group">
        <label for="short_desc_ar">الوصف المختصر (يظهر في بطاقة المنتج) *</label>
        <textarea id="short_desc_ar" name="short_desc_ar" rows="2" required class="input-control">{{ old('short_desc_ar', $product->short_desc_ar) }}</textarea>
      </div>

      <div class="field-group">
        <label for="rte-editor">الوصف التفصيلي المنسّق (Rich Text)</label>
        <div class="rte-wrapper" style="border: 1px solid var(--border-strong); border-radius: var(--radius-md); overflow: hidden; background: var(--bg-page);">
          <div class="rte-toolbar" role="toolbar" aria-label="أدوات التنسيق" style="display: flex; flex-wrap: wrap; gap: 0.35rem; padding: 0.5rem; background: var(--bg-surface-alt); border-bottom: 1px solid var(--border-subtle);">
            <button type="button" class="btn btn-secondary btn-sm js-rte-cmd" data-cmd="bold" title="عريض"><strong>B</strong></button>
            <button type="button" class="btn btn-secondary btn-sm js-rte-cmd" data-cmd="italic" title="مائل"><em>I</em></button>
            <button type="button" class="btn btn-secondary btn-sm js-rte-cmd" data-cmd="underline" title="تسطير"><u>U</u></button>
            <button type="button" class="btn btn-secondary btn-sm js-rte-block" data-tag="H2" title="عنوان رئيسي">H2</button>
            <button type="button" class="btn btn-secondary btn-sm js-rte-block" data-tag="H3" title="عنوان فرعي">H3</button>
            <button type="button" class="btn btn-secondary btn-sm js-rte-cmd" data-cmd="insertUnorderedList" title="قائمة نقطية">• قائمة</button>
            <button type="button" class="btn btn-secondary btn-sm js-rte-cmd" data-cmd="insertOrderedList" title="قائمة مرقمة">1. قائمة</button>
            <button type="button" class="btn btn-secondary btn-sm js-rte-link" title="إدراج رابط">رابط</button>
            <button type="button" class="btn btn-ghost btn-sm js-rte-cmd" data-cmd="removeFormat" title="إزالة التنسيق">مسح التنسيق</button>
          </div>
          <div id="rte-editor" contenteditable="true" dir="rtl" style="min-height: 180px; padding: 0.85rem 1rem; outline: none; line-height: 1.7;">{!! old('description_ar', $product->description_ar) !!}</div>
        </div>
        <textarea id="description_ar" name="description_ar" hidden>{{ old('description_ar', $product->description_ar) }}</textarea>
      </div>

      <div class="form-row-2">
        <div class="field-group">
          <label for="specs_text">الميزات السريعة (افصل بفاصلة)</label>
          <input id="specs_text" name="specs_text" type="text" value="{{ $specsText }}" class="input-control" placeholder="580 واط, كفاءة 22.8%, ضمان 25 سنة" />
        </div>
        <div class="field-group">
          <label for="details_text">المواصفات التقنية (كل سطر: الخاصية: القيمة)</label>
          <textarea id="details_text" name="details_text" rows="4" class="input-control" placeholder="القدرة القصوى: 580 واط&#10;الضمان: 25 سنة">{{ $detailsText }}</textarea>
        </div>
      </div>

      <label style="display: flex; align-items: center; gap: 0.5rem; font-weight: 600;">
        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured)) />
        عرض المنتج في شريط المختارات المميزة (الكاروسيل)
      </label>

      <button type="submit" class="btn btn-primary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
        <span>{{ $product->exists ? 'حفظ التعديلات' : 'إضافة المنتج' }}</span>
      </button>
    </form>
  </div>

  <aside class="admin-preview-sticky">
    <div class="admin-card" style="padding: 1rem;">
      <div style="display: flex; align-items: center; gap: 0.45rem; font-weight: 700; font-size: 0.9rem; margin-bottom: 0.85rem; color: var(--text-secondary);">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
        <span>معاينة بطاقة المنتج</span>
      </div>

      <article class="product-card" style="pointer-events: none;">
        <div class="product-media">
          <img id="preview-img" src="{{ asset($initialImage) }}" alt="معاينة صورة المنتج" />
          <div class="product-badges">
            <span id="preview-badge" class="badge badge-{{ old('badge_variant', $product->badge_variant ?? 'solar') }}" @if(!old('badge_text', $product->badge_text)) style="display:none;" @endif>
              {{ old('badge_text', $product->badge_text) }}
            </span>
            <span id="preview-promo-badge" class="badge" style="background: var(--status-danger); color: #fff; @if(!$product->isOnPromo()) display:none; @endif">
              @if($product->isOnPromo()) -{{ $product->discountPercent() }}% @endif
            </span>
          </div>
        </div>

        <div class="product-body">
          <div id="preview-cat" class="product-cat">{{ $product->category?->name_ar ?? 'الفئة' }}</div>
          <h3 id="preview-title" class="product-title">{{ old('name_ar', $product->name_ar) ?: 'اسم المنتج' }}</h3>
          <p id="preview-desc" class="product-desc">{{ old('short_desc_ar', $product->short_desc_ar) ?: 'الوصف المختصر للمنتج يظهر هنا...' }}</p>

          <ul id="preview-specs" class="product-specs">
            @foreach(array_slice($product->specs_json ?? [], 0, 3) as $sp)
              <li>{{ $sp }}</li>
            @endforeach
          </ul>

          <div class="product-footer">
            <div class="price-block">
              <span id="preview-price" class="price-current">
                {{ number_format((int) old('promo_price', $product->isOnPromo() ? $product->promo_price : ($product->price ?? 0)), 0, '.', ' ') }} د.ت
              </span>
              <del id="preview-old-price" style="font-size: 0.78rem; color: var(--text-muted); @if(!$product->isOnPromo()) display:none; @endif">
                {{ number_format((int) old('price', $product->price ?? 0), 0, '.', ' ') }} د.ت
              </del>
              <span id="preview-unit" class="price-unit">{{ old('unit_ar', $product->unit_ar) ?: 'للوحدة' }}</span>
            </div>
            <div class="card-actions">
              <span class="btn btn-secondary btn-sm">التفاصيل</span>
              <span class="btn btn-primary btn-sm">أضف للسلة</span>
            </div>
          </div>
        </div>
      </article>
    </div>
  </aside>
  </div>
@endsection

@push('scripts')
<script>
  (() => {
    const editor = document.getElementById('rte-editor');
    const hiddenInput = document.getElementById('description_ar');
    if (!editor || !hiddenInput) return;

    const sync = () => {
      hiddenInput.value = editor.innerHTML.trim();
    };

    editor.addEventListener('input', sync);
    editor.closest('form')?.addEventListener('submit', sync);

    document.querySelectorAll('.js-rte-cmd').forEach((btn) => {
      btn.addEventListener('click', () => {
        editor.focus();
        document.execCommand(btn.dataset.cmd, false, null);
        sync();
      });
    });

    document.querySelectorAll('.js-rte-block').forEach((btn) => {
      btn.addEventListener('click', () => {
        editor.focus();
        document.execCommand('formatBlock', false, btn.dataset.tag);
        sync();
      });
    });

    document.querySelector('.js-rte-link')?.addEventListener('click', () => {
      const url = prompt('أدخل رابط URL:');
      if (url) {
        editor.focus();
        document.execCommand('createLink', false, url);
        sync();
      }
    });

    const catSelect = document.getElementById('category_id');
    const subSelect = document.getElementById('subcategory_id');
    if (catSelect && subSelect) {
      const filterSubs = () => {
        const parentId = catSelect.value;
        Array.from(subSelect.options).forEach((opt) => {
          if (!opt.value) return;
          const match = opt.dataset.parent === parentId;
          opt.hidden = !match;
          if (!match && opt.selected) subSelect.value = '';
        });
      };
      catSelect.addEventListener('change', filterSubs);
      filterSubs();
    }

    // Live Product Card Preview
    const assetBase = @json(asset(''));
    const elTitle = document.getElementById('name_ar');
    const elDesc = document.getElementById('short_desc_ar');
    const elPrice = document.getElementById('price');
    const elPromo = document.getElementById('promo_price');
    const elUnit = document.getElementById('unit_ar');
    const elBadge = document.getElementById('badge_text');
    const elBadgeVar = document.querySelector('select[name="badge_variant"]');
    const elSpecs = document.getElementById('specs_text');
    const elImgFile = document.getElementById('image_file');
    const elImgPath = document.getElementById('image_path');

    const pImg = document.getElementById('preview-img');
    const pCat = document.getElementById('preview-cat');
    const pTitle = document.getElementById('preview-title');
    const pDesc = document.getElementById('preview-desc');
    const pPrice = document.getElementById('preview-price');
    const pOldPrice = document.getElementById('preview-old-price');
    const pUnit = document.getElementById('preview-unit');
    const pBadge = document.getElementById('preview-badge');
    const pPromoBadge = document.getElementById('preview-promo-badge');
    const pSpecs = document.getElementById('preview-specs');

    const fmt = (n) => (Number(n) || 0).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ') + ' د.ت';

    const updatePreview = () => {
      if (pTitle) pTitle.textContent = elTitle?.value.trim() || 'اسم المنتج';
      if (pDesc) pDesc.textContent = elDesc?.value.trim() || 'الوصف المختصر للمنتج يظهر هنا...';
      if (pUnit) pUnit.textContent = elUnit?.value.trim() || 'للوحدة';
      if (pCat && catSelect) {
        const opt = catSelect.options[catSelect.selectedIndex];
        pCat.textContent = opt ? opt.textContent.trim() : 'الفئة';
      }

      const price = parseInt(elPrice?.value || '0', 10);
      const promo = parseInt(elPromo?.value || '0', 10);
      const hasPromo = promo > 0 && price > 0 && promo < price;
      if (pPrice) pPrice.textContent = fmt(hasPromo ? promo : price);
      if (pOldPrice) {
        pOldPrice.style.display = hasPromo ? '' : 'none';
        if (hasPromo) pOldPrice.textContent = fmt(price);
      }
      if (pPromoBadge) {
        pPromoBadge.style.display = hasPromo ? '' : 'none';
        if (hasPromo) pPromoBadge.textContent = '-' + Math.round(((price - promo) / price) * 100) + '%';
      }

      if (pBadge) {
        const bText = elBadge?.value.trim() || '';
        pBadge.style.display = bText ? '' : 'none';
        pBadge.textContent = bText;
        pBadge.className = 'badge badge-' + (elBadgeVar?.value || 'solar');
      }

      if (pSpecs) {
        const items = (elSpecs?.value || '').split(',').map((s) => s.trim()).filter(Boolean).slice(0, 3);
        pSpecs.innerHTML = '';
        items.forEach((txt) => {
          const li = document.createElement('li');
          li.textContent = txt;
          pSpecs.appendChild(li);
        });
      }
    };

    [elTitle, elDesc, elPrice, elPromo, elUnit, elBadge, elBadgeVar, elSpecs, catSelect].forEach((el) => {
      el?.addEventListener('input', updatePreview);
      el?.addEventListener('change', updatePreview);
    });

    elImgPath?.addEventListener('input', () => {
      const val = elImgPath.value.trim();
      if (val && pImg && !elImgFile?.files?.length) {
        pImg.src = val.startsWith('http') ? val : assetBase.replace(/\/$/, '') + '/' + val.replace(/^\//, '');
      }
    });

    elImgFile?.addEventListener('change', () => {
      const file = elImgFile.files?.[0];
      if (file && pImg) {
        pImg.src = URL.createObjectURL(file);
      }
    });

    updatePreview();
  })();
</script>
<link rel="stylesheet" href="{{ asset('vendor/dropzone/dropzone.min.css') }}" />
<style>
  .noves-dropzone {
    border: 2px dashed var(--border-strong);
    border-radius: var(--radius-md);
    background: var(--bg-page);
    min-height: 120px;
    padding: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 0.75rem;
    transition: border-color 150ms, background-color 150ms;
    cursor: pointer;
  }
  .noves-dropzone:hover,
  .noves-dropzone.dz-drag-hover {
    border-color: var(--accent-primary-hover);
    background: var(--accent-soft);
  }
  .noves-dropzone .dz-message {
    margin: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.35rem;
    color: var(--text-secondary);
    font-size: 0.88rem;
    font-weight: 600;
    text-align: center;
  }
  .noves-dropzone .dz-message svg {
    color: var(--accent-primary-hover);
  }
  .noves-dropzone .dz-message small {
    font-size: 0.76rem;
    font-weight: 400;
    color: var(--text-muted);
  }
  .noves-dropzone .dz-preview .dz-progress {
    display: none;
  }
</style>
<script src="{{ asset('vendor/dropzone/dropzone.min.js') }}"></script>
<script>
  (() => {
    if (typeof Dropzone === 'undefined') return;
    Dropzone.autoDiscover = false;

    const bindDropzoneToInput = (selector, inputId, options) => {
      const el = document.querySelector(selector);
      const input = document.getElementById(inputId);
      if (!el || !input) return;

      const dz = new Dropzone(el, {
        url: '#upload',
        autoProcessQueue: false,
        maxFiles: 1,
        addRemoveLinks: true,
        dictRemoveFile: 'إزالة',
        dictCancelUpload: 'إلغاء',
        dictMaxFilesExceeded: 'يمكنك رفع ملف واحد فقط.',
        ...options,
      });

      dz.on('addedfile', (file) => {
        if (dz.files.length > 1) {
          dz.removeFile(dz.files[0]);
        }
        const dt = new DataTransfer();
        dt.items.add(file);
        input.files = dt.files;
        input.dispatchEvent(new Event('change', { bubbles: true }));
      });

      dz.on('removedfile', () => {
        input.value = '';
        input.dispatchEvent(new Event('change', { bubbles: true }));
      });
    };

    bindDropzoneToInput('#image-dropzone', 'image_file', {
      acceptedFiles: 'image/*',
      maxFilesize: 4,
      dictInvalidFileType: 'يرجى اختيار ملف صورة صالح.',
      dictFileTooBig: 'حجم الصورة يتجاوز الحد المسموح (4MB).',
    });

    bindDropzoneToInput('#pdf-dropzone', 'document_file', {
      acceptedFiles: 'application/pdf,.pdf',
      maxFilesize: 10,
      dictInvalidFileType: 'يرجى اختيار ملف PDF فقط.',
      dictFileTooBig: 'حجم الملف يتجاوز الحد المسموح (10MB).',
    });

    // Multi-image gallery Dropzone
    const galleryEl = document.querySelector('#gallery-dropzone');
    const galleryInput = document.getElementById('gallery_files');
    if (galleryEl && galleryInput) {
      const syncGalleryFiles = (files) => {
        const dt = new DataTransfer();
        files.forEach((f) => dt.items.add(f));
        galleryInput.files = dt.files;
      };

      const gDz = new Dropzone(galleryEl, {
        url: '#upload',
        autoProcessQueue: false,
        maxFiles: 10,
        acceptedFiles: 'image/*',
        maxFilesize: 4,
        addRemoveLinks: true,
        dictRemoveFile: 'إزالة',
        dictCancelUpload: 'إلغاء',
        dictMaxFilesExceeded: 'الحد الأقصى 10 صور.',
        dictInvalidFileType: 'يرجى اختيار ملفات صور صالحة.',
        dictFileTooBig: 'حجم الصورة يتجاوز الحد المسموح (4MB).',
      });

      gDz.on('addedfile', () => syncGalleryFiles(gDz.files));
      gDz.on('removedfile', () => syncGalleryFiles(gDz.files));
    }

    const elImgFile = document.getElementById('image_file');
    const elImgPath = document.getElementById('image_path');
    const pImg = document.getElementById('preview-img');
    const assetBase = @json(asset(''));
    elImgFile?.addEventListener('change', () => {
      if (!elImgFile.files?.length && pImg && elImgPath?.value.trim()) {
        const val = elImgPath.value.trim();
        pImg.src = val.startsWith('http') ? val : assetBase.replace(/\/$/, '') + '/' + val.replace(/^\//, '');
      }
    });
  })();
</script>
@endpush
