@extends('layouts.app')

@section('title', 'تأكيد الطلب — نوفيس ستور')

@section('content')
  <section class="section">
    <div class="container">
      <div class="order-steps" aria-label="مراحل الطلب">
        <div class="order-step is-active"><span>1</span><strong>مراجعة السلة</strong></div>
        <div class="order-step is-active"><span>2</span><strong>بيانات التوصيل</strong></div>
        <div class="order-step is-active"><span>3</span><strong>تأكيد الطلب</strong></div>
      </div>

      <div class="confirmation-card">
        <div class="confirm-icon">✓</div>
        <h1>تم استلام طلبك بنجاح!</h1>
        <p style="color: var(--text-secondary); margin: 0 0 1.25rem;">
          شكراً لتواصلك مع <strong>Noves Store</strong>. رقم طلبك المرجعي هو:
        </p>
        <div class="confirm-ref">#{{ $order->ref_number }}</div>

        <div class="confirm-details">
          <div><strong>العميل:</strong> {{ $order->customer_name }} ({{ $order->customer_phone }})</div>
          <div><strong>العنوان:</strong> {{ $order->city }} — {{ $order->address }}</div>
          <div><strong>طريقة الاستلام:</strong> {{ $order->delivery_method === 'pickup' ? 'استلام من المستودع' : 'توصيل للعنوان' }}</div>
          <div>
            <strong>المنتجات:</strong>
            @foreach($order->items as $item)
              {{ $item->product_name }} (×{{ $item->quantity }})@if(!$loop->last)، @endif
            @endforeach
          </div>
          <div style="padding-top: 0.5rem; border-top: 1px solid var(--border-subtle);">
            <strong>المجموع الإجمالي:</strong> {{ number_format($order->total, 0, '.', ' ') }} د.ت
          </div>
        </div>

        <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 0.75rem; margin-top: 1.5rem;">
          <button type="button" onclick="window.print()" class="btn btn-secondary">طباعة وصل الطلب</button>
          <a href="{{ route('store.index') }}" class="btn btn-primary">العودة إلى المتجر</a>
        </div>
      </div>
    </div>
  </section>
@endsection
