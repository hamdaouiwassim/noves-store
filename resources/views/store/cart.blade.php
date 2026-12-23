@extends('layouts.app')

@section('title', __('store.cart_title') . ' — Noves Store')

@section('content')
  <section class="section">
    <div class="container">
      <nav class="pd-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('store.index') }}">{{ __('store.home') }}</a>
        <span>/</span>
        <strong>{{ __('store.cart_title') }}</strong>
      </nav>

      <div class="order-steps">
        <div class="order-step is-active"><span>1</span><strong>{{ __('store.step_1') }}</strong></div>
        <div class="order-step is-active"><span>2</span><strong>{{ __('store.step_2') }}</strong></div>
        <div class="order-step"><span>3</span><strong>{{ __('store.step_3') }}</strong></div>
      </div>

      @if($errors->any())
        <div class="checkout-panel" style="margin-bottom: 1.5rem; border-color: var(--status-danger);">
          <ul style="margin: 0; padding-inline-start: 1.25rem;">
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
              <h2>{{ __('store.selected_items') }} ({{ $totalQty }})</h2>
              @if(count($items) > 0)
                <form method="POST" action="{{ route('cart.clear') }}">
                  @csrf
                  <button type="submit" class="btn btn-ghost btn-sm" style="color: var(--status-danger);">{{ __('store.clear_cart') }}</button>
                </form>
              @endif
            </div>

            @forelse($items as $entry)
              <div class="cart-page-row">
                <a href="{{ route('store.product', $entry['product']) }}">
                  <img class="cart-page-thumb" src="{{ asset($entry['product']->image) }}" alt="{{ $entry['product']->localized_name }}" />
                </a>
                <div class="cart-page-meta">
                  <div style="min-width: 180px; flex: 1;">
                    <span style="font-size: 0.74rem; color: var(--text-muted);">{{ $entry['product']->category->localized_name }} · {{ $entry['product']->sku }}</span>
                    <div style="font-weight: 700; font-size: 0.96rem;">
                      <a href="{{ route('store.product', $entry['product']) }}">{{ $entry['product']->localized_name }}</a>
                    </div>
                    <div style="font-size: 0.82rem; color: var(--text-muted);"><bdi dir="ltr">{{ number_format($entry['unit_price'], 0, '.', ' ') }}</bdi> {{ __('store.currency') }} {{ $entry['product']->localized_unit }}</div>
                  </div>
                  <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <form method="POST" action="{{ route('cart.update') }}" class="qty-controls">
                      @csrf
                      <input type="hidden" name="product_id" value="{{ $entry['product']->id }}" />
                      <button type="submit" name="quantity" value="{{ $entry['qty'] - 1 }}" aria-label="-">−</button>
                      <span>{{ $entry['qty'] }}</span>
                      <button type="submit" name="quantity" value="{{ $entry['qty'] + 1 }}" aria-label="+">+</button>
                    </form>
                    <strong style="min-width: 85px; text-align: end;"><bdi dir="ltr">{{ number_format($entry['line_total'], 0, '.', ' ') }}</bdi> {{ __('store.currency') }}</strong>
                    <form method="POST" action="{{ route('cart.remove') }}">
                      @csrf
                      <input type="hidden" name="product_id" value="{{ $entry['product']->id }}" />
                      <button type="submit" class="btn btn-ghost btn-sm" style="color: var(--status-danger);" aria-label="Remove">✕</button>
                    </form>
                  </div>
                </div>
              </div>
            @empty
              <div style="text-align: center; padding: 2.5rem 1rem; color: var(--text-muted);">
                <p style="margin: 0 0 1rem;">{{ __('store.empty_cart') }}</p>
                <a href="{{ route('store.index') }}#catalog" class="btn btn-primary btn-sm">{{ __('store.browse_products') }}</a>
              </div>
            @endforelse
          </section>

          <section class="checkout-panel">
            <h2 style="margin: 0 0 1rem;">{{ __('store.customer_info') }}</h2>
            <form id="order-form" method="POST" action="{{ route('order.place') }}" class="order-form">
              @csrf
              <div class="form-row-2">
                <div class="field-group">
                  <label for="cust-name">{{ __('store.full_name') }} *</label>
                  <input id="cust-name" name="customer_name" type="text" required value="{{ old('customer_name') }}" class="input-control" />
                </div>
                <div class="field-group">
                  <label for="cust-phone">{{ __('store.phone') }} *</label>
                  <input id="cust-phone" name="customer_phone" type="tel" required value="{{ old('customer_phone') }}" class="input-control" />
                </div>
              </div>

              <div class="form-row-2">
                <div class="field-group">
                  <label for="cust-email">{{ __('store.email') }}</label>
                  <input id="cust-email" name="customer_email" type="email" value="{{ old('customer_email') }}" class="input-control" />
                </div>
                <div class="field-group">
                  <label for="cust-city">{{ __('store.city') }} *</label>
                  <select id="cust-city" name="city" required class="input-control">
                    <option value="">{{ __('store.choose_city') }}</option>
                    @foreach(['تونس / Tunis', 'أريانة / Ariana', 'بن عروس / Ben Arous', 'منوبة / Manouba', 'نابل / Nabeul', 'سوسة / Sousse', 'المنستير / Monastir', 'صفاقس / Sfax', 'بنزرت / Bizerte', 'قابس / Gabès', 'أخرى / Autre'] as $c)
                      <option value="{{ $c }}" @selected(old('city') === $c)>{{ $c }}</option>
                    @endforeach
                  </select>
                </div>
              </div>

              <div class="field-group">
                <label for="cust-address">{{ __('store.address') }} *</label>
                <input id="cust-address" name="address" type="text" required value="{{ old('address') }}" class="input-control" />
              </div>

              <div class="form-row-2">
                <div class="field-group">
                  <label for="delivery-method">{{ __('store.delivery_method') }}</label>
                  <select id="delivery-method" name="delivery_method" class="input-control">
                    <option value="delivery" @selected(old('delivery_method') === 'delivery')>Livraison / توصيل ({{ $storeSettings['shipping_fee'] }} {{ __('store.currency') }})</option>
                    <option value="pickup" @selected(old('delivery_method') === 'pickup')>Retrait / استلام من المستودع ({{ __('store.free') }})</option>
                  </select>
                </div>
                <div class="field-group">
                  <label for="payment-method">{{ __('store.payment_method') }}</label>
                  <select id="payment-method" name="payment_method" class="input-control">
                    <option value="cod" @selected(old('payment_method') === 'cod')>Paiement à la livraison / الدفع عند الاستلام</option>
                    <option value="bank" @selected(old('payment_method') === 'bank')>Virement bancaire / تحويل بنكي</option>
                    <option value="quote" @selected(old('payment_method') === 'quote')>Facture proforma / طلب عرض سعر</option>
                  </select>
                </div>
              </div>

              <div class="field-group">
                <label for="cust-notes">{{ __('store.notes') }}</label>
                <input id="cust-notes" name="notes" type="text" value="{{ old('notes') }}" class="input-control" />
              </div>
            </form>
          </section>
        </div>

        <aside class="checkout-summary">
          @php
            $freeThreshold = (int) ($storeSettings['free_shipping_threshold'] ?? 2500);
            $shippingFee = (int) ($storeSettings['shipping_fee'] ?? 15);
            $shipping = ($subtotal === 0 || $subtotal >= $freeThreshold) ? 0 : $shippingFee;
            $total = $subtotal + $shipping;
          @endphp
          <div class="checkout-panel summary-sticky">
            <h2 style="margin: 0 0 1rem;">{{ __('store.order_summary') }}</h2>
            <div class="summary-rows">
              <div class="summary-row">
                <span>{{ __('store.subtotal') }}</span>
                <strong><bdi dir="ltr">{{ number_format($subtotal, 0, '.', ' ') }}</bdi> {{ __('store.currency') }}</strong>
              </div>
              <div class="summary-row">
                <span>{{ __('store.shipping') }}</span>
                <strong>@if($shipping === 0 && $subtotal > 0){{ __('store.free') }}@else<bdi dir="ltr">{{ number_format($shipping, 0, '.', ' ') }}</bdi> {{ __('store.currency') }}@endif</strong>
              </div>
              <div class="summary-row summary-total">
                <span>{{ __('store.total') }}</span>
                <strong><bdi dir="ltr">{{ number_format($total, 0, '.', ' ') }}</bdi> {{ __('store.currency') }}</strong>
              </div>
            </div>
            <button type="submit" form="order-form" class="btn btn-primary" style="width: 100%; margin-top: 1.25rem;" @disabled(count($items) === 0)>
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                <polyline points="20 6 9 17 4 12"/>
              </svg>
              <span>{{ __('store.submit_order') }}</span>
            </button>
          </div>
        </aside>
      </div>
    </div>
  </section>
@endsection
