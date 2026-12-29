<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'لوحة الإدارة — نوفيس ستور')</title>
  <link rel="stylesheet" href="{{ asset('css/fonts.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/theme.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/components.css') }}" />
  <style>
    .admin-shell { display: grid; grid-template-columns: minmax(0, 1fr); min-height: 90dvh; }
    @media (min-width: 960px) {
      .admin-shell { grid-template-columns: 250px minmax(0, 1fr); }
      .admin-sidebar { position: sticky; top: 0; height: 100dvh; overflow-y: auto; }
    }
    .admin-sidebar { background: var(--color-charcoal-950); color: #f8fafc; padding: 1.25rem; display: flex; flex-direction: column; gap: 1.25rem; }
    .admin-sidebar-footer { margin-top: auto; display: flex; flex-wrap: wrap; gap: 0.5rem; padding-top: 1rem; border-top: 1px solid rgba(255, 255, 255, 0.08); }
    @media (min-width: 960px) { .admin-sidebar-footer { flex-direction: column; } }
    .admin-nav { display: flex; flex-wrap: nowrap; overflow-x: auto; gap: 0.4rem; }
    @media (min-width: 960px) { .admin-nav { flex-direction: column; overflow-x: visible; } }
    .admin-link { display: inline-flex; align-items: center; gap: 0.6rem; padding: 0.65rem 0.9rem; border-radius: var(--radius-md); color: #cbd5e1; font-weight: 600; font-size: 0.9rem; white-space: nowrap; transition: 150ms; }
    .admin-link svg { width: 18px; height: 18px; flex-shrink: 0; }
    .admin-link:hover, .admin-link.is-active { background: rgba(120, 214, 36, 0.16); color: var(--color-lime-400); }
    .admin-main { padding: 1.25rem; background: var(--bg-page); min-width: 0; min-height: 90dvh; display: flex; flex-direction: column; }
    @media (min-width: 768px) { .admin-main { padding: 2rem; } }
    .admin-topbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 1.5rem; }
    .admin-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 1rem; margin-bottom: 1.75rem; }
    .admin-stat { background: var(--bg-surface); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 1.25rem; box-shadow: var(--shadow-sm); }
    .admin-stat-head { display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; color: var(--text-muted); font-size: 0.88rem; margin-bottom: 0.35rem; }
    .admin-stat-head svg { width: 18px; height: 18px; color: var(--accent-primary-hover); flex-shrink: 0; }
    .admin-stat strong { display: block; font-size: 1.65rem; font-family: var(--font-mono); color: var(--accent-primary-hover); }
    .admin-card { background: var(--bg-surface); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 1.25rem; box-shadow: var(--shadow-sm); overflow-x: auto; }
    .admin-table { width: 100%; border-collapse: collapse; font-size: 0.9rem; min-width: 600px; }
    .admin-table th, .admin-table td { padding: 0.75rem 0.85rem; border-bottom: 1px solid var(--border-subtle); text-align: start; vertical-align: middle; }
    .admin-table th { color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase; }
    .admin-shell input[type="number"] { direction: rtl; text-align: right; unicode-bidi: plaintext; }
    .admin-shell input[type="tel"],
    .admin-shell input[dir="ltr"] { direction: ltr; text-align: right; unicode-bidi: isolate; }
  </style>
</head>
<body>
  <div class="admin-shell">
    <aside class="admin-sidebar">
      <div style="display: flex; align-items: center; justify-content: space-between;">
        <a href="{{ route('admin.dashboard') }}" style="font-weight: 800; font-size: 1.15rem; color: var(--color-lime-400); display: inline-flex; align-items: center; gap: 0.5rem;">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
          <span>NOVES Admin</span>
        </a>
      </div>

      <nav class="admin-nav" aria-label="قائمة الإدارة">
        <a href="{{ route('admin.dashboard') }}" class="admin-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
          <span>لوحة القيادة</span>
        </a>
        <a href="{{ route('admin.categories.index') }}" class="admin-link {{ request()->routeIs('admin.categories.*') ? 'is-active' : '' }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
          <span>الفئات والفئات الفرعية</span>
        </a>
        <a href="{{ route('admin.products.index') }}" class="admin-link {{ request()->routeIs('admin.products.*') ? 'is-active' : '' }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
          <span>المنتجات</span>
        </a>
        <a href="{{ route('admin.orders.index') }}" class="admin-link {{ request()->routeIs('admin.orders.*') ? 'is-active' : '' }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
          <span>الطلبات</span>
        </a>
        <a href="{{ route('admin.settings.edit') }}" class="admin-link {{ request()->routeIs('admin.settings.*') ? 'is-active' : '' }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg>
          <span>إعدادات المتجر</span>
        </a>
      </nav>

      <div class="admin-sidebar-footer">
        <a href="{{ route('store.index') }}" class="btn btn-primary btn-sm" style="flex: 1; width: 100%;">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
          <span>عرض المتجر</span>
        </a>
        <form method="POST" action="{{ route('admin.logout') }}" style="flex: 1; width: 100%; margin: 0;">
          @csrf
          <button type="submit" class="btn btn-secondary btn-sm" style="width: 100%;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            <span>تسجيل الخروج</span>
          </button>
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

      <footer style="margin-top: auto; padding-top: 1.5rem; border-top: 1px solid var(--border-subtle); font-size: 0.82rem; color: var(--text-muted); text-align: center;">
        © {{ date('Y') }} Noves Store · Made with <span aria-label="love" style="color: #ef4444;">♥</span> by
        <a href="https://www.facebook.com/hamdouiwassim" target="_blank" rel="noopener noreferrer" style="color: var(--accent-primary-hover); font-weight: 600; text-decoration: underline;">
          Wassim Hamdaoui
        </a>
      </footer>
    </div>
  </div>

  @if(session('toast'))
    <div id="toast" class="toast is-visible" role="status" aria-live="polite">{{ session('toast') }}</div>
    <script>setTimeout(() => document.getElementById('toast')?.classList.remove('is-visible'), 2800);</script>
  @endif
  @stack('scripts')
</body>
</html>
