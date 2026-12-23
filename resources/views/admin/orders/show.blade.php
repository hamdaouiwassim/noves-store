@extends('layouts.admin')

@section('heading', 'تفاصيل الطلب #' . $order->ref_number)

@section('actions')
  <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary btn-sm">
    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
    <span>العودة للطلبات</span>
  </a>
@endsection

@section('content')
  <div class="checkout-layout">
    <div class="admin-card">
      <h2 style="margin-top: 0;">المنتجات المطلوبة</h2>
      <table class="admin-table">
        <thead>
          <tr>
            <th>المنتج</th>
            <th>سعر الوحدة</th>
            <th>الكمية</th>
            <th>المجموع</th>
          </tr>
        </thead>
        <tbody>
          @foreach($order->items as $item)
            <tr>
              <td><strong>{{ $item->product_name }}</strong></td>
              <td>{{ number_format($item->unit_price, 0, '.', ' ') }} د.ت</td>
              <td>×{{ $item->quantity }}</td>
              <td><strong>{{ number_format($item->line_total, 0, '.', ' ') }} د.ت</strong></td>
            </tr>
          @endforeach
        </tbody>
      </table>
      <div style="margin-top: 1rem; display: grid; gap: 0.4rem; text-align: end;">
        <div>المجموع الفرعي: <strong>{{ number_format($order->subtotal, 0, '.', ' ') }} د.ت</strong></div>
        <div>التوصيل: <strong>{{ $order->shipping === 0 ? 'مجاني' : number_format($order->shipping, 0, '.', ' ') . ' د.ت' }}</strong></div>
        <div style="font-size: 1.2rem;">الإجمالي: <strong>{{ number_format($order->total, 0, '.', ' ') }} د.ت</strong></div>
      </div>
    </div>

    <div class="admin-card">
      <h2 style="margin-top: 0;">معلومات العميل والحالة</h2>
      <div style="display: grid; gap: 0.6rem; font-size: 0.92rem; margin-bottom: 1.25rem;">
        <div><strong>الاسم:</strong> {{ $order->customer_name }}</div>
        <div><strong>الهاتف:</strong> {{ $order->customer_phone }}</div>
        @if($order->customer_email)<div><strong>البريد:</strong> {{ $order->customer_email }}</div>@endif
        <div><strong>العنوان:</strong> {{ $order->city }} — {{ $order->address }}</div>
        @if($order->notes)<div><strong>ملاحظات:</strong> {{ $order->notes }}</div>@endif
      </div>

      <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="order-form">
        @csrf
        @method('PATCH')
        <div class="field-group">
          <label for="status">تحديث حالة الطلب</label>
          <select id="status" name="status" class="input-control">
            @foreach(['pending' => 'قيد الانتظار', 'confirmed' => 'مؤكد', 'shipped' => 'قيد الشحن', 'delivered' => 'تم التسليم', 'cancelled' => 'ملغى'] as $val => $label)
              <option value="{{ $val }}" @selected($order->status === $val)>{{ $label }}</option>
            @endforeach
          </select>
        </div>
        <button type="submit" class="btn btn-primary">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
          <span>حفظ الحالة</span>
        </button>
      </form>
    </div>
  </div>
@endsection
