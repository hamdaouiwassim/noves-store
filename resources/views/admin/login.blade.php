<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>تسجيل الدخول — لوحة إدارة نوفيس ستور</title>
  <link rel="stylesheet" href="{{ asset('css/theme.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/components.css') }}" />
</head>
<body style="display: grid; place-items: center; min-height: 100dvh; padding: 1rem;">
  <div class="checkout-panel" style="width: 100%; max-width: 420px;">
    <div style="text-align: center; margin-bottom: 1.5rem;">
      <span class="badge badge-solar" style="margin-bottom: 0.6rem;">Noves Store Admin</span>
      <h1 style="margin: 0; font-size: 1.45rem;">تسجيل دخول الإدارة</h1>
      <p style="margin: 0.35rem 0 0; font-size: 0.88rem; color: var(--text-muted);">
        أدخل بيانات حساب المدير لإدارة الفئات والمنتجات والطلبات.
      </p>
    </div>

    @if($errors->any())
      <div style="padding: 0.75rem; border-radius: var(--radius-md); background: rgba(220,38,38,0.1); color: var(--status-danger); font-size: 0.86rem; margin-bottom: 1rem;">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ route('admin.login.submit') }}" class="order-form">
      @csrf
      <div class="field-group">
        <label for="email">البريد الإلكتروني</label>
        <input id="email" name="email" type="email" required value="{{ old('email', 'admin@noves-engineering.com') }}" class="input-control" />
      </div>
      <div class="field-group">
        <label for="password">كلمة المرور</label>
        <input id="password" name="password" type="password" required class="input-control" placeholder="••••••••" />
      </div>
      <label style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.86rem;">
        <input type="checkbox" name="remember" /> تذكرني
      </label>
      <button type="submit" class="btn btn-primary" style="width: 100%;">دخول إلى لوحة الإدارة</button>
    </form>

    <div style="text-align: center; margin-top: 1.25rem;">
      <a href="{{ route('store.index') }}" style="font-size: 0.85rem; color: var(--text-muted);">← العودة إلى المتجر</a>
    </div>
  </div>
</body>
</html>
