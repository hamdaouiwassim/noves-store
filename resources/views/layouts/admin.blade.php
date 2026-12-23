<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'لوحة الإدارة — نوفيس ستور')</title>
  <link rel="stylesheet" href="{{ asset('css/theme.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/components.css') }}" />
  <style>
    .admin-shell { display: grid; grid-template-columns: minmax(0, 1fr); min-height: 100dvh; }
    @media (min-width: 960px) { .admin-shell { grid-template-columns: 250px minmax(0, 1fr); } }
    .admin-sidebar { background: var(--color-charcoal-950); color: #f8fafc; padding: 1.25rem; display: flex; flex-direction: column; gap: 1.25rem; }
    .admin-nav { display: flex; flex-wrap: nowrap; overflow-x: auto; gap: 0.4rem; }
    @media (min-width: 960px) { .admin-nav { flex-direction: column; overflow-x: visible; } }
    .admin-link { padding: 0.65rem 0.9rem; border-radius: var(--radius-md); color: #cbd5e1; font-weight: 600; font-size: 0.9rem; white-space: nowrap; transition: 150ms; }
    .admin-link:hover, .admin-link.is-active { background: rgba(120, 214, 36, 0.16); color: var(--color-lime-400); }
    .admin-main { padding: 1.25rem; background: var(--bg-page); min-width: 0; }
    @media (min-width: 768px) { .admin-main { padding: 2rem; } }
    .admin-topbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 1.5rem; }
    .admin-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 1rem; margin-bottom: 1.75rem; }
    .admin-stat { background: var(--bg-surface); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 1.25rem; box-shadow: var(--shadow-sm); }
    .admin-stat strong { display: block; font-size: 1.65rem; font-family: var(--font-mono); color: var(--accent-primary-hover); }
    .admin-card { background: var(--bg-surface); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 1.25rem; box-shadow: var(--shadow-sm); overflow-x: auto; }
    .admin-table { width: 100%; border-collapse: collapse; font-size: 0.9rem; min-width: 600px; }
    .admin-table th, .admin-table td { padding: 0.75rem 0.85rem; border-bottom: 1px solid var(--border-subtle); text-align: start; vertical-align: middle; }
    .admin-table th { color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase; }
  </style>
</head>
<body>
  <div class="admin-shell">
    <aside class="admin-sidebar">
      <div style="display: flex; align-items: center; justify-content: space-between;">
        <a href="{{ route('admin.dashboard') }}" style="font-weight: 800; font-size: 1.15rem; color: var(--color-lime-400);">
          NOVES Admin
        </a>
        <a href="{{ route('store.index') }}" class="badge badge-neutral" style="font-size: 0.7rem;">عرض المتجر</a>
      </div>

      <nav class="admin-nav" aria-label="قائمة الإدارة">
        <a href="{{ route('admin.dashboard') }}" class="admin-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">لوحة القيادة</a>
        <a href="{{ route('admin.categories.index') }}" class="admin-link {{ request()->routeIs('admin.categories.*') ? 'is-active' : '' }}">الفئات والفئات الفرعية</a>
        <a href="{{ route('admin.products.index') }}" class="admin-link {{ request()->routeIs('admin.products.*') ? 'is-active' : '' }}">المنتجات</a>
        <a href="{{ route('admin.orders.index') }}" class="admin-link {{ request()->routeIs('admin.orders.*') ? 'is-active' : '' }}">الطلبات</a>
        <a href="{{ route('admin.settings.edit') }}" class="admin-link {{ request()->routeIs('admin.settings.*') ? 'is-active' : '' }}">إعدادات المتجر</a>
      </nav>

      <div style="margin-top: auto;">
        <form method="POST" action="{{ route('admin.logout') }}">
          @csrf
          <button type="submit" class="btn btn-secondary btn-sm" style="width: 100%;">تسجيل الخروج</button>
        </form>
      </div>
    </aside>

    <div class="admin-main">
      <div class="admin-topbar">
        <h1 style="margin: 0; font-size: 1.45rem;">@yield('heading', 'لوحة الإدارة')</h1>
        <div>@yield('actions')</div>
      </div>

      @if($errors->any())
        <div class="admin-card" style="margin-bottom: 1.25rem; border-color: var(--status-danger);">
          <strong style="color: var(--status-danger);">يرجى تصحيح الأخطاء التالية:</strong>
          <ul style="margin: 0.4rem 0 0; padding-inline-start: 1.25rem;">
            @foreach($errors->all() as $err)
              <li>{{ $err }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      @yield('content')
    </div>
  </div>

  @if(session('toast'))
    <div id="toast" class="toast is-visible" role="status" aria-live="polite">{{ session('toast') }}</div>
    <script>setTimeout(() => document.getElementById('toast')?.classList.remove('is-visible'), 2800);</script>
  @endif
  @stack('scripts')
</body>
</html>
