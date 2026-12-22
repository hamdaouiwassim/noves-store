@extends('layouts.admin')

@section('heading', $category->exists ? 'تعديل الفئة: ' . $category->name_ar : 'إضافة فئة جديدة')

@section('actions')
  <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary btn-sm">← العودة</a>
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

      <button type="submit" class="btn btn-primary">{{ $category->exists ? 'حفظ التعديلات' : 'إنشاء الفئة' }}</button>
    </form>
  </div>
@endsection
