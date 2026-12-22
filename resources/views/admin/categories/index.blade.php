@extends('layouts.admin')

@section('heading', 'إدارة الفئات والفئات الفرعية')

@section('actions')
  <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm">+ إضافة فئة جديدة</a>
@endsection

@section('content')
  <div class="admin-card">
    <table class="admin-table">
      <thead>
        <tr>
          <th>الاسم</th>
          <th>المعرّف (Slug)</th>
          <th>الفئة الرئيسية</th>
          <th>الترتيب</th>
          <th>المنتجات</th>
          <th>إجراءات</th>
        </tr>
      </thead>
      <tbody>
        @foreach($categories as $cat)
          <tr>
            <td><strong>{{ $cat->name_ar }}</strong></td>
            <td style="font-family: var(--font-mono); font-size: 0.82rem;">{{ $cat->slug }}</td>
            <td>{{ $cat->parent ? $cat->parent->name_ar : '— فئة رئيسية —' }}</td>
            <td>{{ $cat->sort_order }}</td>
            <td>{{ $cat->products_count }}</td>
            <td style="display: flex; gap: 0.4rem;">
              <a href="{{ route('admin.categories.edit', $cat) }}" class="btn btn-secondary btn-sm">تعديل</a>
              <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" onsubmit="return confirm('هل تريد حذف هذه الفئة؟')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-ghost btn-sm" style="color: var(--status-danger);">حذف</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
@endsection
