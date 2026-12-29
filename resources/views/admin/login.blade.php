<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>تسجيل الدخول — لوحة إدارة نوفيس ستور</title>
  <link rel="stylesheet" href="{{ asset('css/fonts.css') }}" />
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
      <button type="submit" class="btn btn-primary" style="width: 100%;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
        <span>دخول إلى لوحة الإدارة</span>
      </button>
    </form>

    <div style="text-align: center; margin-top: 1.25rem;">
      <a href="{{ route('store.index') }}" style="font-size: 0.85rem; color: var(--text-muted); display: inline-flex; align-items: center; gap: 0.35rem;">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        <span>العودة إلى المتجر</span>
      </a>
    </div>
  </div>
</body>
</html>
