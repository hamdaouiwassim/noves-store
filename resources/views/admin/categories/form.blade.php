@extends('layouts.admin')

@section('heading', $category->exists ? 'تعديل الفئة: ' . $category->name_ar : 'إضافة فئة جديدة')

@section('actions')
  <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary btn-sm">
    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
    <span>العودة</span>
  </a>
@endsection

@section('content')
  <div class="admin-card" style="max-width: 640px;">
    <form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="order-form">
      @csrf
      @if($category->exists) @method('PUT') @endif

      <div class="field-group">
        <label for="name_ar">اسم الفئة (بالعربية) *</label>
        <input id="name_ar" name="name_ar" type="text" required value="{{ old('name_ar', $category->name_ar) }}" class="input-control" />
      </div>

      <div class="field-group">
        <label for="slug">المعرّف (Slug — اختياري عند الإنشاء)</label>
        <input id="slug" name="slug" type="text" value="{{ old('slug', $category->slug) }}" class="input-control" placeholder="مثال: photovoltaique" />
      </div>

      <div class="form-row-2">
        <div class="field-group">
          <label for="parent_id">الفئة الرئيسية (اتركه فارغاً للفئة الأساسية)</label>
          <select id="parent_id" name="parent_id" class="input-control">
            <option value="">— فئة رئيسية —</option>
            @foreach($parents as $p)
              <option value="{{ $p->id }}" @selected(old('parent_id', $category->parent_id) == $p->id)>{{ $p->name_ar }}</option>
            @endforeach
          </select>
        </div>

        <div class="field-group">
          <label for="sort_order">ترتيب العرض</label>
          <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $category->sort_order ?? 0) }}" class="input-control" />
        </div>
      </div>

      <button type="submit" class="btn btn-primary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
        <span>{{ $category->exists ? 'حفظ التعديلات' : 'إنشاء الفئة' }}</span>
      </button>
    </form>
  </div>
@endsection
