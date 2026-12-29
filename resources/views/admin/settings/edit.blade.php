@extends('layouts.admin')

@section('heading', 'إعدادات المتجر ومعلومات الاتصال')

@section('content')
  <div class="admin-card" style="max-width: 820px;">
    <form method="POST" action="{{ route('admin.settings.update') }}" class="order-form">
      @csrf
      @method('PUT')

      <div class="form-row-2">
        <div class="field-group">
          <label for="store_name">اسم المتجر *</label>
          <input id="store_name" name="store_name" type="text" required value="{{ old('store_name', $settings['store_name']) }}" class="input-control" />
        </div>
        <div class="field-group">
          <label for="website_url">الموقع الإلكتروني</label>
          <input id="website_url" name="website_url" type="text" value="{{ old('website_url', $settings['website_url']) }}" class="input-control" placeholder="www.noves-engineering.com" />
        </div>
      </div>

      <div class="field-group">
        <label for="announcement_text">نص الشريط الإعلاني العلوي</label>
        <input id="announcement_text" name="announcement_text" type="text" value="{{ old('announcement_text', $settings['announcement_text']) }}" class="input-control" />
      </div>

      <div class="form-row-2">
        <div class="field-group">
          <label for="email">البريد الإلكتروني للمتجر *</label>
          <input id="email" name="email" type="email" required value="{{ old('email', $settings['email']) }}" class="input-control" />
        </div>
        <div class="field-group">
          <label for="phone">رقم الهاتف *</label>
          <input id="phone" name="phone" type="tel" dir="ltr" required value="{{ old('phone', $settings['phone']) }}" class="input-control" />
        </div>
      </div>

      <div class="form-row-2">
        <div class="field-group">
          <label for="whatsapp">رقم واتساب</label>
          <input id="whatsapp" name="whatsapp" type="tel" dir="ltr" value="{{ old('whatsapp', $settings['whatsapp']) }}" class="input-control" />
        </div>
        <div class="field-group">
          <label for="simulator_whatsapp">رقم واتساب محاكي الطاقة (Devis)</label>
          <input id="simulator_whatsapp" name="simulator_whatsapp" type="tel" dir="ltr" value="{{ old('simulator_whatsapp', $settings['simulator_whatsapp']) }}" class="input-control" placeholder="+216 92 045 389" />
        </div>
      </div>

      <div class="field-group">
        <label for="working_hours">أوقات العمل</label>
        <input id="working_hours" name="working_hours" type="text" value="{{ old('working_hours', $settings['working_hours']) }}" class="input-control" />
      </div>

      <div class="field-group">
        <label for="address">العنوان الكامل للمتجر *</label>
        <input id="address" name="address" type="text" required value="{{ old('address', $settings['address']) }}" class="input-control" />
      </div>

      <div class="form-row-2">
        <div class="field-group">
          <label for="shipping_fee">مصاريف التوصيل (د.ت) *</label>
          <input id="shipping_fee" name="shipping_fee" type="number" min="0" required value="{{ old('shipping_fee', $settings['shipping_fee']) }}" class="input-control" />
        </div>
        <div class="field-group">
          <label for="free_shipping_threshold">حد التوصيل المجاني (د.ت) *</label>
          <input id="free_shipping_threshold" name="free_shipping_threshold" type="number" min="0" required value="{{ old('free_shipping_threshold', $settings['free_shipping_threshold']) }}" class="input-control" />
        </div>
      </div>

      <button type="submit" class="btn btn-primary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
        <span>حفظ الإعدادات</span>
      </button>
    </form>
  </div>
@endsection
