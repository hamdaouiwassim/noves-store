@extends('layouts.admin')

@section('heading', 'إدارة الطلبات')

@section('content')
  <div class="admin-card">
    <table class="admin-table">
      <thead>
        <tr>
          <th>المرجع</th>
          <th>العميل</th>
          <th>المدينة</th>
          <th>الاستلام / الدفع</th>
          <th>الإجمالي</th>
          <th>الحالة</th>
          <th>التاريخ</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @forelse($orders as $order)
          <tr>
            <td><strong>#{{ $order->ref_number }}</strong></td>
            <td>{{ $order->customer_name }}<br><small style="color:var(--text-muted);">{{ $order->customer_phone }}</small></td>
            <td>{{ $order->city }}</td>
            <td>{{ $order->delivery_method }} / {{ $order->payment_method }}</td>
            <td><strong>{{ number_format($order->total, 0, '.', ' ') }} د.ت</strong></td>
            <td><span class="badge badge-neutral">{{ $order->status }}</span></td>
            <td style="font-size: 0.8rem; color: var(--text-muted);">{{ $order->created_at->format('Y-m-d H:i') }}</td>
            <td>
              <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-secondary btn-sm">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                <span>التفاصيل</span>
              </a>
            </td>
          </tr>
        @empty
          <tr><td colspan="8" style="text-align: center; color: var(--text-muted);">لا توجد طلبات مسجلة بعد.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection
