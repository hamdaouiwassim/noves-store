@extends('layouts.admin')

@section('heading', 'لوحة القيادة')

@section('actions')
  <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">
    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    <span>إضافة منتج</span>
  </a>
@endsection

@section('content')
  <div class="admin-stats">
    <div class="admin-stat">
      <div class="admin-stat-head">
        <span>إجمالي الفئات</span>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
      </div>
      <strong>{{ $stats['categories'] }}</strong>
    </div>
    <div class="admin-stat">
      <div class="admin-stat-head">
        <span>إجمالي المنتجات</span>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
      </div>
      <strong>{{ $stats['products'] }}</strong>
    </div>
    <div class="admin-stat">
      <div class="admin-stat-head">
        <span>إجمالي الطلبات</span>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
      </div>
      <strong>{{ $stats['orders'] }}</strong>
    </div>
    <div class="admin-stat">
      <div class="admin-stat-head">
        <span>المبيعات (د.ت)</span>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/><path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/></svg>
      </div>
      <strong>{{ number_format($stats['revenue'], 0, '.', ' ') }}</strong>
    </div>
  </div>

  <div class="admin-card">
    <div class="panel-head">
      <h2>أحدث الطلبات</h2>
      <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary btn-sm">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
        <span>عرض كل الطلبات</span>
      </a>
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
            <td>
              <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-secondary btn-sm">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                <span>عرض</span>
              </a>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" style="text-align: center; color: var(--text-muted);">لا توجد طلبات حتى الآن.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection
