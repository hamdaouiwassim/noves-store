@extends('layouts.app')

@section('title', __('store.step_3') . ' — Noves Store')

@section('content')
  <section class="section">
    <div class="container">
      <div class="order-steps">
        <div class="order-step is-active"><span>1</span><strong>{{ __('store.step_1') }}</strong></div>
        <div class="order-step is-active"><span>2</span><strong>{{ __('store.step_2') }}</strong></div>
        <div class="order-step is-active"><span>3</span><strong>{{ __('store.step_3') }}</strong></div>
      </div>

      <div class="confirmation-card">
        <div class="confirm-icon">✓</div>
        <h1>{{ __('store.order_success') }}</h1>
        <div class="confirm-ref">#{{ $order->ref_number }}</div>

        <div class="confirm-details">
          <div><strong>{{ __('store.full_name') }}:</strong> {{ $order->customer_name }} ({{ $order->customer_phone }})</div>
          <div><strong>{{ __('store.address') }}:</strong> {{ $order->city }} — {{ $order->address }}</div>
          <div>
            <strong>{{ __('store.selected_items') }}:</strong>
            @foreach($order->items as $item)
              {{ $item->product_name }} (×{{ $item->quantity }})@if(!$loop->last), @endif
            @endforeach
          </div>
          <div style="padding-top: 0.5rem; border-top: 1px solid var(--border-subtle);">
            <strong>{{ __('store.total') }}:</strong> <bdi dir="ltr">{{ number_format($order->total, 0, '.', ' ') }}</bdi> {{ __('store.currency') }}
          </div>
        </div>

        <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 0.75rem; margin-top: 1.5rem;">
          <button type="button" onclick="window.print()" class="btn btn-secondary">{{ __('store.print_receipt') }}</button>
          <a href="{{ route('store.index') }}" class="btn btn-primary">{{ __('store.back_store') }}</a>
        </div>
      </div>
    </div>
  </section>
@endsection
