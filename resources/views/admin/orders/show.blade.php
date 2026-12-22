@extends('layouts.admin')

@section('heading', 'تفاصيل الطلب #' . $order->ref_number)

@section('actions')
  <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary btn-sm">← العودة للطلبات</a>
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
        <button type="submit" class="btn btn-primary">حفظ الحالة</button>
      </form>
    </div>
  </div>
@endsection
