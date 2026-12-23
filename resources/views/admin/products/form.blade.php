@extends('layouts.admin')

@section('heading', $product->exists ? 'تعديل المنتج: ' . $product->name_ar : 'إضافة منتج جديد')

@section('actions')
  <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-sm">← العودة</a>
@endsection

@section('content')
  @php
    $specsText = old('specs_text', implode(', ', $product->specs_json ?? []));
    $detailsText = old('details_text', collect($product->details_json ?? [])->map(fn($v, $k) => "$k: $v")->implode("\n"));
  @endphp

  <div class="admin-card" style="max-width: 820px;">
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
          <label for="price">السعر (د.ت) *</label>
          <input id="price" name="price" type="number" min="1" required value="{{ old('price', $product->price) }}" class="input-control" />
        </div>
        <div class="field-group">
          <label for="unit_ar">الوحدة *</label>
          <input id="unit_ar" name="unit_ar" type="text" required value="{{ old('unit_ar', $product->unit_ar) }}" class="input-control" placeholder="للوحدة / للوح الواحد" />
        </div>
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

      <div class="form-row-2">
        <div class="field-group">
          <label for="image_file">رفع صورة جديدة (JPG/PNG)</label>
          <input id="image_file" name="image_file" type="file" accept="image/*" class="input-control" />
        </div>
        <div class="field-group">
          <label for="image_path">أو مسار صورة حالي</label>
          <input id="image_path" name="image_path" type="text" value="{{ old('image_path', $product->image) }}" class="input-control" />
        </div>
      </div>

      <div class="field-group">
        <label for="document_file">ملف البطاقة التقنية / الوثيقة التفصيلية (PDF اختياري، حد أقصى 10MB)</label>
        <input id="document_file" name="document_file" type="file" accept="application/pdf,.pdf" class="input-control" />
        @if($product->document_path)
          <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 1rem; margin-top: 0.4rem; font-size: 0.85rem;">
            <a href="{{ route('store.product.document', $product) }}" style="color: var(--accent-primary-hover); text-decoration: underline;">
              تحميل الملف الحالي (PDF)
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

      <button type="submit" class="btn btn-primary">{{ $product->exists ? 'حفظ التعديلات' : 'إضافة المنتج' }}</button>
    </form>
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
  })();
</script>
@endpush
