@extends('layouts.admin')

@section('heading', 'إدارة المنتجات')

@section('actions')
  <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">
    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    <span>إضافة منتج جديد</span>
  </a>
@endsection

@section('content')
  <div class="admin-card">
    <table class="admin-table">
      <thead>
        <tr>
          <th>الصورة</th>
          <th>المنتج والمرجع</th>
          <th>الفئة</th>
          <th>السعر</th>
          <th>المخزون</th>
          <th>مميز</th>
          <th>إجراءات</th>
        </tr>
      </thead>
      <tbody>
        @foreach($products as $product)
          <tr>
            <td><img src="{{ asset($product->image) }}" alt="" style="width: 48px; height: 48px; object-fit: cover; border-radius: var(--radius-sm);" /></td>
            <td>
              <strong>{{ $product->name_ar }}</strong><br>
              <small style="font-family: var(--font-mono); color: var(--text-muted);">{{ $product->sku }}</small>
            </td>
            <td>
              {{ $product->category?->name_ar }}
              @if($product->subcategory)
                <br><small style="color: var(--text-muted);">{{ $product->subcategory->name_ar }}</small>
              @endif
            </td>
            <td>
              @if($product->isOnPromo())
                <strong style="color: var(--status-danger);">{{ number_format($product->promo_price, 0, '.', ' ') }} د.ت</strong>
                <span class="badge badge-solar">-{{ $product->discountPercent() }}%</span><br>
                <del style="font-size: 0.78rem; color: var(--text-muted);">{{ number_format($product->price, 0, '.', ' ') }} د.ت</del>
              @else
                <strong>{{ number_format($product->price, 0, '.', ' ') }} د.ت</strong>
              @endif
            </td>
            <td>{{ $product->stock }}</td>
            <td>{!! $product->is_featured ? '<span class="badge badge-solar">نعم</span>' : '—' !!}</td>
            <td style="display: flex; gap: 0.4rem; align-items: center;">
              <a href="{{ route('store.product', $product) }}" target="_blank" rel="noopener" class="btn btn-secondary btn-sm" title="معاينة المنتج في المتجر">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                <span>معاينة</span>
              </a>
              <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-secondary btn-sm">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
                <span>تعديل</span>
              </a>
              <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('هل تريد حذف هذا المنتج؟')">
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
