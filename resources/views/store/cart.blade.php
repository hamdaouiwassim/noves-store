@extends('layouts.app')

@section('title', 'سلة المشتريات وإتمام الطلب — نوفيس ستور')

@section('content')
  <section class="section">
    <div class="container">
      <nav class="pd-breadcrumb" aria-label="مسار التنقل">
        <a href="{{ route('store.index') }}">الرئيسية</a>
        <span>/</span>
        <strong>سلة المشتريات وإتمام الطلب</strong>
      </nav>

      <div class="order-steps" aria-label="مراحل الطلب">
        <div class="order-step is-active"><span>1</span><strong>مراجعة السلة</strong></div>
        <div class="order-step is-active"><span>2</span><strong>بيانات التوصيل</strong></div>
        <div class="order-step"><span>3</span><strong>تأكيد الطلب</strong></div>
      </div>

      @if($errors->any())
        <div class="checkout-panel" style="margin-bottom: 1.5rem; border-color: var(--status-danger);">
          <strong style="color: var(--status-danger);">يرجى التحقق من الحقول التالية:</strong>
          <ul style="margin: 0.5rem 0 0; padding-inline-start: 1.25rem;">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <div class="checkout-layout">
        <div class="checkout-main">
          <section class="checkout-panel">
            <div class="panel-head">
              <h2>المنتجات المختارة ({{ $totalQty }})</h2>
              @if(count($items) > 0)
                <form method="POST" action="{{ route('cart.clear') }}">
                  @csrf
                  <button type="submit" class="btn btn-ghost btn-sm" style="color: var(--status-danger);">إفراغ السلة</button>
                </form>
              @endif
            </div>

            @forelse($items as $entry)
              <div class="cart-page-row">
                <a href="{{ route('store.product', $entry['product']) }}">
                  <img class="cart-page-thumb" src="{{ asset($entry['product']->image) }}" alt="{{ $entry['product']->name_ar }}" />
                </a>
                <div class="cart-page-meta">
                  <div style="min-width: 180px; flex: 1;">
                    <span style="font-size: 0.74rem; color: var(--text-muted);">{{ $entry['product']->category->name_ar }} · {{ $entry['product']->sku }}</span>
                    <div style="font-weight: 700; font-size: 0.96rem;">
                      <a href="{{ route('store.product', $entry['product']) }}">{{ $entry['product']->name_ar }}</a>
                    </div>
                    <div style="font-size: 0.82rem; color: var(--text-muted);">{{ number_format($entry['product']->price, 0, '.', ' ') }} د.ت {{ $entry['product']->unit_ar }}</div>
                  </div>
                  <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <form method="POST" action="{{ route('cart.update') }}" class="qty-controls">
                      @csrf
                      <input type="hidden" name="product_id" value="{{ $entry['product']->id }}" />
                      <button type="submit" name="quantity" value="{{ $entry['qty'] - 1 }}" aria-label="إنقاص الكمية">−</button>
                      <span>{{ $entry['qty'] }}</span>
                      <button type="submit" name="quantity" value="{{ $entry['qty'] + 1 }}" aria-label="زيادة الكمية">+</button>
                    </form>
                    <strong style="min-width: 85px; text-align: end;">{{ number_format($entry['line_total'], 0, '.', ' ') }} د.ت</strong>
                    <form method="POST" action="{{ route('cart.remove') }}">
                      @csrf
                      <input type="hidden" name="product_id" value="{{ $entry['product']->id }}" />
                      <button type="submit" class="btn btn-ghost btn-sm" style="color: var(--status-danger);" aria-label="حذف">✕</button>
                    </form>
                  </div>
                </div>
              </div>
            @empty
              <div style="text-align: center; padding: 2.5rem 1rem; color: var(--text-muted);">
                <p style="margin: 0 0 1rem;">سلة المشتريات فارغة حالياً.</p>
                <a href="{{ route('store.index') }}#catalog" class="btn btn-primary btn-sm">تصفح المنتجات</a>
              </div>
            @endforelse
          </section>

          <section class="checkout-panel">
            <h2 style="margin: 0 0 1rem;">بيانات العميل والتوصيل</h2>
            <form id="order-form" method="POST" action="{{ route('order.place') }}" class="order-form">
              @csrf
              <div class="form-row-2">
                <div class="field-group">
                  <label for="cust-name">الاسم الكامل *</label>
                  <input id="cust-name" name="customer_name" type="text" required value="{{ old('customer_name') }}" class="input-control" placeholder="مثال: أحمد بن علي" />
                </div>
                <div class="field-group">
                  <label for="cust-phone">رقم الهاتف *</label>
                  <input id="cust-phone" name="customer_phone" type="tel" required value="{{ old('customer_phone') }}" class="input-control" placeholder="مثال: 20 123 456" />
                </div>
              </div>

              <div class="form-row-2">
                <div class="field-group">
                  <label for="cust-email">البريد الإلكتروني (اختياري)</label>
                  <input id="cust-email" name="customer_email" type="email" value="{{ old('customer_email') }}" class="input-control" placeholder="name@example.com" />
                </div>
                <div class="field-group">
                  <label for="cust-city">الولاية / المدينة *</label>
                  <select id="cust-city" name="city" required class="input-control">
                    <option value="">اختر الولاية…</option>
                    @foreach(['تونس', 'أريانة', 'بن عروس', 'منوبة', 'نابل', 'سوسة', 'المنستير', 'صفاقس', 'بنزرت', 'قابس', 'ولاية أخرى'] as $c)
                      <option value="{{ $c }}" @selected(old('city') === $c)>{{ $c }}</option>
                    @endforeach
                  </select>
                </div>
              </div>

              <div class="field-group">
                <label for="cust-address">العنوان الكامل للتوصيل *</label>
                <input id="cust-address" name="address" type="text" required value="{{ old('address') }}" class="input-control" placeholder="الشارع، الحي، الرمز البريدي…" />
              </div>

              <div class="form-row-2">
                <div class="field-group">
                  <label for="delivery-method">طريقة الاستلام</label>
                  <select id="delivery-method" name="delivery_method" class="input-control">
                    <option value="delivery" @selected(old('delivery_method') === 'delivery')>توصيل إلى العنوان (15 د.ت · مجاني ≥ 2 500 د.ت)</option>
                    <option value="pickup" @selected(old('delivery_method') === 'pickup')>استلام مباشر من المستودع (مجاني)</option>
                  </select>
                </div>
                <div class="field-group">
                  <label for="payment-method">طريقة الدفع</label>
                  <select id="payment-method" name="payment_method" class="input-control">
                    <option value="cod" @selected(old('payment_method') === 'cod')>الدفع عند الاستلام</option>
                    <option value="bank" @selected(old('payment_method') === 'bank')>تحويل بنكي</option>
                    <option value="quote" @selected(old('payment_method') === 'quote')>طلب فاتورة أولية / عرض سعر</option>
                  </select>
                </div>
              </div>

              <div class="field-group">
                <label for="cust-notes">ملاحظات إضافية (اختياري)</label>
                <input id="cust-notes" name="notes" type="text" value="{{ old('notes') }}" class="input-control" placeholder="مواعيد التوصيل المفضلة أو تفاصيل تقنية…" />
              </div>
            </form>
          </section>
        </div>

        <aside class="checkout-summary">
          @php
            $shipping = ($subtotal === 0 || $subtotal >= 2500) ? 0 : 15;
            $total = $subtotal + $shipping;
          @endphp
          <div class="checkout-panel summary-sticky">
            <h2 style="margin: 0 0 1rem;">ملخص الطلب</h2>
            <div class="summary-rows">
              <div class="summary-row">
                <span>المجموع الفرعي</span>
                <strong>{{ number_format($subtotal, 0, '.', ' ') }} د.ت</strong>
              </div>
              <div class="summary-row">
                <span>مصاريف التوصيل</span>
                <strong>{{ ($shipping === 0 && $subtotal > 0) ? 'مجاني' : number_format($shipping, 0, '.', ' ') . ' د.ت' }}</strong>
              </div>
              <div class="summary-row summary-total">
                <span>المجموع الإجمالي</span>
                <strong>{{ number_format($total, 0, '.', ' ') }} د.ت</strong>
              </div>
            </div>
            <button type="submit" form="order-form" class="btn btn-primary" style="width: 100%; margin-top: 1.25rem;" @disabled(count($items) === 0)>
              تأكيد وإرسال الطلب
            </button>
          </div>
        </aside>
      </div>
    </div>
  </section>
@endsection
