@extends('layouts.admin')

@section('heading', 'إدارة المنتجات')

@section('actions')
  <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">+ إضافة منتج جديد</a>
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
            <td><strong>{{ number_format($product->price, 0, '.', ' ') }} د.ت</strong></td>
            <td>{{ $product->stock }}</td>
            <td>{!! $product->is_featured ? '<span class="badge badge-solar">نعم</span>' : '—' !!}</td>
            <td style="display: flex; gap: 0.4rem;">
              <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-secondary btn-sm">تعديل</a>
              <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('هل تريد حذف هذا المنتج؟')">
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
