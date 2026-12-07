
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex,nofollow">

    <title>@yield('title', 'مدیریت فروشگاه') | KimaPet</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #233b62;
            --primary-light: #edf2fa;
            --orange: #f05a28;
            --bg: #f5f7fb;
            --white: #fff;
            --text: #202b3c;
            --muted: #8490a3;
            --border: #e9edf3;
            --sidebar-width: 260px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Vazirmatn', sans-serif;
            background: var(--bg);
            color: var(--text);
            font-size: 14px;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            font-family: inherit;
            cursor: pointer;
        }

        .admin-wrapper {
            min-height: 100vh;
        }

        .sidebar {
            width: var(--sidebar-width);
            position: fixed;
            right: 0;
            top: 0;
            bottom: 0;
            background: var(--white);
            border-left: 1px solid var(--border);
            z-index: 1000;
            display: flex;
            flex-direction: column;
            transition: transform .25s ease;
        }

        .sidebar-brand {
            height: 76px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 24px;
            border-bottom: 1px solid var(--border);
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: var(--primary);
            color: white;
            display: grid;
            place-items: center;
            font-size: 20px;
            font-weight: 800;
        }

        .brand-title {
            font-size: 16px;
            font-weight: 800;
            color: var(--primary);
        }

        .brand-subtitle {
            color: var(--muted);
            font-size: 11px;
        }

        .sidebar-content {
            padding: 22px 14px;
            flex: 1;
            overflow-y: auto;
        }

        .menu-label {
            color: #a1aaba;
            font-size: 11px;
            font-weight: 700;
            padding: 0 14px;
            margin: 12px 0 10px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            margin-bottom: 5px;
            border-radius: 10px;
            color: #69778b;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .menu-link:hover,
        .menu-link.active {
            background: var(--primary-light);
            color: var(--primary);
        }

        .menu-link.disabled {
            opacity: .45;
            cursor: not-allowed;
        }

        .menu-icon {
            width: 20px;
            text-align: center;
            font-size: 17px;
        }

        .soon {
            margin-right: auto;
            font-size: 9px;
            color: #8490a3;
            background: #f1f3f7;
            padding: 3px 7px;
            border-radius: 5px;
        }

        .sidebar-footer {
            border-top: 1px solid var(--border);
            padding: 16px;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #fff0e9;
            color: var(--orange);
            display: grid;
            place-items: center;
            font-weight: 800;
        }

        .profile-name {
            font-size: 12px;
            font-weight: 700;
        }

        .profile-role {
            font-size: 11px;
            color: var(--muted);
        }

        .main-area {
            margin-right: var(--sidebar-width);
            min-height: 100vh;
        }

        .topbar {
            height: 76px;
            background: var(--white);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
        }

        .topbar-title {
            font-size: 16px;
            font-weight: 800;
        }

        .topbar-subtitle {
            font-size: 11px;
            color: var(--muted);
            margin-top: 3px;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .date-label {
            color: var(--muted);
            font-size: 12px;
        }

        .content {
            padding: 30px;
            max-width: 1600px;
            margin: auto;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        .page-title {
            font-size: 21px;
            font-weight: 800;
            margin: 0 0 5px;
        }

        .page-description {
            color: var(--muted);
            font-size: 12px;
            margin: 0;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 22px;
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            font-size: 20px;
        }

        .stat-icon.blue { background: #edf3ff; color: #4779d4; }
        .stat-icon.orange { background: #fff0e9; color: #ed713e; }
        .stat-icon.green { background: #e9f8ef; color: #28a66a; }
        .stat-icon.purple { background: #f3edff; color: #8961d4; }

        .stat-number {
            font-size: 27px;
            font-weight: 800;
            margin-top: 17px;
        }

        .stat-title {
            color: var(--muted);
            font-size: 12px;
            margin-top: 4px;
        }

        .panel-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 22px;
            margin-bottom: 20px;
        }

        .panel-card-title {
            font-weight: 800;
            font-size: 15px;
            margin: 0 0 18px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
        }

        th {
            background: #f8f9fc;
            color: #8490a3;
            font-size: 11px;
            font-weight: 700;
            padding: 14px;
            text-align: right;
        }

        td {
            padding: 15px 14px;
            border-bottom: 1px solid var(--border);
            font-size: 12px;
        }

        .status {
            display: inline-block;
            padding: 5px 11px;
            border-radius: 20px;
            font-size: 11px;
            background: #fff4e5;
            color: #bd7920;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 9px;
            padding: 10px 17px;
            font-size: 12px;
            font-weight: 700;
            background: var(--primary);
            color: white;
        }

        .btn:hover {
            opacity: .9;
        }

        .btn-orange {
            background: var(--orange);
        }

        .menu-toggle {
            display: none;
            border: 0;
            background: var(--primary-light);
            color: var(--primary);
            border-radius: 9px;
            width: 38px;
            height: 38px;
            font-size: 20px;
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 25, 40, .4);
            z-index: 900;
        }

        .empty-state {
            text-align: center;
            padding: 35px;
            color: var(--muted);
        }

        .logout-form {
            margin: 0;
        }

        @media(max-width: 1100px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 768px) {
            .sidebar {
                transform: translateX(100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar-overlay.show {
                display: block;
            }

            .main-area {
                margin-right: 0;
            }

            .topbar {
                padding: 0 16px;
                height: 65px;
            }

            .menu-toggle {
                display: block;
            }

            .content {
                padding: 20px 14px;
            }

            .stats-grid {
                gap: 10px;
            }

            .stat-card {
                padding: 15px;
            }

            .stat-number {
                font-size: 22px;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .date-label {
                display: none;
            }
        }

        @media(max-width: 420px) {
            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }

            .stat-icon {
                width: 35px;
                height: 35px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="admin-wrapper">

    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    <aside class="sidebar" id="sidebar">

        <div class="sidebar-brand">
            <div class="brand-icon">K</div>
            <div>
                <div class="brand-title">kimaPet</div>
                <div class="brand-subtitle">مدیریت فروشگاه حیوانات</div>
            </div>
        </div>

        <div class="sidebar-content">

            <div class="menu-label">مدیریت اصلی</div>

            <a href="{{ route('admin.dashboard') }}"
               class="menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="menu-icon">▦</span>
                داشبورد
            </a>

            <div class="menu-label">فروشگاه</div>

            <a href="{{ route('admin.categories.index') }}"
            class="menu-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
             <span class="menu-icon">▦</span>
             دسته‌بندی‌ها
         </a>

         <a href="{{ route('admin.products.index') }}"
         class="menu-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
          <span class="menu-icon">□</span>
          محصولات
      </a>

      <a href="{{ route('admin.discounts.index') }}"
      class="menu-link {{ request()->routeIs('admin.discounts.*') ? 'active' : '' }}">
       <span class="menu-icon">٪</span>
       تخفیف‌ها
   </a>

            <a href="{{ route('admin.orders.index') }}"
            class="menu-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
             <span class="menu-icon">▤</span>
             سفارش‌ها
         </a>
         <a href="{{ route('admin.customers.index') }}"
         class="menu-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
          <span class="menu-icon">♙</span>
          مشتریان
      </a>

            <div class="menu-label">محتوا و تأمین</div>

            <a href="{{ route('admin.posts.index') }}"
            class="menu-link {{ request()->routeIs('admin.posts.*') ? 'active' : '' }}">
             <span class="menu-icon">▤</span>
             مقالات وبلاگ
         </a>

            <a href="{{ route('admin.post-categories.index') }}"
   class="menu-link {{ request()->routeIs('admin.post-categories.*') ? 'active' : '' }}">
    <span class="menu-icon">▤</span>
    دسته‌بندی وبلاگ
</a>
            <a href="{{ route('admin.suppliers.index') }}"
            class="menu-link {{ request()->routeIs('admin.suppliers.*') ? 'active' : '' }}">
             <span class="menu-icon">▤</span>
             تأمین‌کنندگان
         </a>

         <a href="{{ route('admin.media.index') }}"
   class="menu-link {{ request()->routeIs('admin.media.*') ? 'active' : '' }}">
    <span class="menu-icon">▧</span>
    کتابخانه رسانه‌ها
</a>

            <div class="menu-label">سیستم</div>

            <a href="{{ route('admin.settings.index') }}"
            class="menu-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
             <span class="menu-icon">⚙</span>
             تنظیمات
         </a>

        </div>

        <div class="sidebar-footer">

            <div class="admin-profile">
        
                <div class="profile-avatar">
                    {{ auth()->check() ? mb_substr(auth()->user()->name ?? 'م', 0, 1) : 'م' }}
                </div>
        
                <div>
                    <div class="profile-name">
                        {{ auth()->user()->name ?? 'مدیر فروشگاه' }}
                    </div>
        
                    <div class="profile-role">
                        مدیر فروشگاه
                    </div>
                </div>
        
            </div>
        
        </div>

    </aside>


    <main class="main-area">

        <header class="topbar">

            <div style="display:flex;align-items:center;gap:12px">

                <button
                    type="button"
                    class="menu-toggle"
                    onclick="toggleSidebar()"
                    aria-label="باز کردن منو"
                >
                    ☰
                </button>

                <div>
                    <div class="topbar-title">
                        @yield('header', 'داشبورد')
                    </div>

                    <div class="topbar-subtitle">
                        به پنل مدیریت KimaPet خوش آمدید
                    </div>
                </div>

            </div>

            <div class="topbar-left">

                <span class="date-label">
                    {{ now()->format('Y/m/d') }}
                </span>

                <form
                    action="{{ route('admin.logout') }}"
                    method="POST"
                    class="logout-form"
                >
                    @csrf

                    <button type="submit" class="btn btn-orange">
                        خروج از حساب
                    </button>
                </form>

            </div>

        </header>


        <section class="content">
            @yield('content')
        </section>

    </main>

</div>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('sidebarOverlay').classList.toggle('show');
    }

    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('sidebarOverlay').classList.remove('show');
    }
</script>

@stack('scripts')

</body>
</html>
