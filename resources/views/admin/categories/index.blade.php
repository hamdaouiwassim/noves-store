@extends('layouts.admin')

@section('heading', 'إدارة الفئات والفئات الفرعية')

@section('actions')
  <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm">
    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    <span>إضافة فئة جديدة</span>
  </a>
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
              <a href="{{ route('admin.categories.edit', $cat) }}" class="btn btn-secondary btn-sm">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
                <span>تعديل</span>
              </a>
              <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" onsubmit="return confirm('هل تريد حذف هذه الفئة؟')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-ghost btn-sm" style="color: var(--status-danger);">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                  <span>حذف</span>
                </button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
@endsection
