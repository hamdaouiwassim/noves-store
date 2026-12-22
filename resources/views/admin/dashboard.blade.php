@extends('layouts.admin')

@section('heading', 'لوحة القيادة')

@section('actions')
  <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">+ إضافة منتج</a>
@endsection

@section('content')
  <div class="admin-stats">
    <div class="admin-stat">
      <span>إجمالي الفئات</span>
      <strong>{{ $stats['categories'] }}</strong>
    </div>
    <div class="admin-stat">
      <span>إجمالي المنتجات</span>
      <strong>{{ $stats['products'] }}</strong>
    </div>
    <div class="admin-stat">
      <span>إجمالي الطلبات</span>
      <strong>{{ $stats['orders'] }}</strong>
    </div>
    <div class="admin-stat">
      <span>المبيعات (د.ت)</span>
      <strong>{{ number_format($stats['revenue'], 0, '.', ' ') }}</strong>
    </div>
  </div>

  <div class="admin-card">
    <div class="panel-head">
      <h2>أحدث الطلبات</h2>
      <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary btn-sm">عرض كل الطلبات</a>
    </div>
    <table class="admin-table">
      <thead>
        <tr>
          <th>المرجع</th>
          <th>العميل</th>
          <th>المدينة</th>
          <th>العناصر</th>
          <th>الإجمالي</th>
          <th>الحالة</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @forelse($recentOrders as $order)
          <tr>
            <td><strong>#{{ $order->ref_number }}</strong></td>
            <td>{{ $order->customer_name }}<br><small style="color:var(--text-muted);">{{ $order->customer_phone }}</small></td>
            <td>{{ $order->city }}</td>
            <td>{{ $order->items_count }}</td>
            <td><strong>{{ number_format($order->total, 0, '.', ' ') }} د.ت</strong></td>
            <td><span class="badge badge-neutral">{{ $order->status }}</span></td>
            <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-secondary btn-sm">عرض</a></td>
          </tr>
        @empty
          <tr><td colspan="7" style="text-align: center; color: var(--text-muted);">لا توجد طلبات حتى الآن.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection
