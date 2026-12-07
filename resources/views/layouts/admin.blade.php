<!DOCTYPE html>
<html class="dark" lang="vi">
  <head>
    <meta charset="utf-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta content="width=device-width, initial-scale=1.0, viewport-fit=cover" name="viewport" />
    <meta name="theme-color" content="#101922" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}" />
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}" />
    <title>@yield('title', 'HealthBooker | Trang Quản Trị')</title>
    @include('partials.theme-init')
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link
      href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&amp;display=swap"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
      rel="stylesheet"
    />
    <style>
      .material-symbols-outlined {
        font-variation-settings: "FILL" 0, "wght" 400, "GRAD" 0, "opsz" 24;
      }
      @media (min-width: 1024px) {
        html {
          font-size: 106.25%; /* 16px -> 17px on desktop */
        }
      }
    </style>
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              primary: "#137fec",
              "background-light": "#f6f7f8",
              "background-dark": "#101922",
              "slate-850": "#162231",
            },
            fontFamily: {
              display: ["Manrope", "sans-serif"],
            },
            borderRadius: {
              DEFAULT: "0.25rem",
              lg: "0.5rem",
              xl: "0.75rem",
              full: "9999px",
            },
          },
        },
      };
    </script>
    @stack('styles')
  </head>
  <body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-50">
    <div id="adminSidebarBackdrop" class="fixed inset-0 z-40 bg-slate-900/50 hidden lg:hidden"></div>

    <div class="flex min-h-screen w-full overflow-x-hidden">
      <aside
        id="adminSidebar"
        class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col bg-white dark:bg-slate-850 border-r border-slate-200 dark:border-slate-800 transform -translate-x-full transition-transform duration-200 lg:static lg:translate-x-0 shrink-0"
      >
        <div class="flex h-16 lg:h-20 border-b border-slate-200 dark:border-slate-800 px-5 items-center justify-between">
          <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            <div class="size-7 text-primary shrink-0">
              <svg fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <g clip-path="url(#clip0_6_330_admin)">
                  <path
                    clip-rule="evenodd"
                    d="M24 0.757355L47.2426 24L24 47.2426L0.757355 24L24 0.757355ZM21 35.7574V12.2426L9.24264 24L21 35.7574Z"
                    fill="currentColor"
                    fill-rule="evenodd"
                  ></path>
                </g>
                <defs>
                  <clipPath id="clip0_6_330_admin">
                    <rect fill="white" height="48" width="48"></rect>
                  </clipPath>
                </defs>
              </svg>
            </div>
            <h1 class="text-lg font-bold">HealthBooker</h1>
          </a>
          <button
            type="button"
            id="adminSidebarClose"
            aria-label="Đóng thanh điều hướng"
            class="lg:hidden flex items-center justify-center min-h-[44px] min-w-[44px] rounded-lg text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800"
          >
            <span class="material-symbols-outlined">close</span>
          </button>
        </div>

        <nav class="flex-1 space-y-1.5 p-4 overflow-y-auto">
          <a
            class="{{ request()->routeIs('admin.dashboard')
                ? 'flex items-center gap-3 rounded-lg bg-primary/10 px-3 py-2.5 min-h-[44px] text-primary dark:bg-primary/20'
                : 'flex items-center gap-3 rounded-lg px-3 py-2.5 min-h-[44px] text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-50' }}"
            href="{{ route('admin.dashboard') }}"
          >
            <span class="material-symbols-outlined !text-xl">dashboard</span>
            <span class="text-sm font-medium">Tổng quan</span>
          </a>
          <a
            class="{{ request()->routeIs('admin.manage-doctors')
                ? 'flex items-center gap-3 rounded-lg bg-primary/10 px-3 py-2.5 min-h-[44px] text-primary dark:bg-primary/20'
                : 'flex items-center gap-3 rounded-lg px-3 py-2.5 min-h-[44px] text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-50' }}"
            href="{{ route('admin.manage-doctors') }}"
          >
            <span class="material-symbols-outlined !text-xl">stethoscope</span>
            <span class="text-sm font-medium">Quản lý Bác sĩ</span>
          </a>
          <a
            class="{{ request()->routeIs('admin.manage-patients')
                ? 'flex items-center gap-3 rounded-lg bg-primary/10 px-3 py-2.5 min-h-[44px] text-primary dark:bg-primary/20'
                : 'flex items-center gap-3 rounded-lg px-3 py-2.5 min-h-[44px] text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-50' }}"
            href="{{ route('admin.manage-patients') }}"
          >
            <span class="material-symbols-outlined !text-xl">groups</span>
            <span class="text-sm font-medium">Quản lý Bệnh nhân</span>
          </a>
          <a
            class="{{ request()->routeIs('admin.manage-bookings')
                ? 'flex items-center gap-3 rounded-lg bg-primary/10 px-3 py-2.5 min-h-[44px] text-primary dark:bg-primary/20'
                : 'flex items-center gap-3 rounded-lg px-3 py-2.5 min-h-[44px] text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-50' }}"
            href="{{ route('admin.manage-bookings') }}"
          >
            <span class="material-symbols-outlined !text-xl">calendar_month</span>
            <span class="text-sm font-medium">Quản lý Lịch hẹn</span>
          </a>
          <a
            class="{{ request()->routeIs('admin.manage-specializations')
                ? 'flex items-center gap-3 rounded-lg bg-primary/10 px-3 py-2.5 min-h-[44px] text-primary dark:bg-primary/20'
                : 'flex items-center gap-3 rounded-lg px-3 py-2.5 min-h-[44px] text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-50' }}"
            href="{{ route('admin.manage-specializations') }}"
          >
            <span class="material-symbols-outlined !text-xl">category</span>
            <span class="text-sm font-medium">Quản lý Chuyên khoa</span>
          </a>
          <a
            class="{{ request()->routeIs('admin.manage-reports')
                ? 'flex items-center gap-3 rounded-lg bg-primary/10 px-3 py-2.5 min-h-[44px] text-primary dark:bg-primary/20'
                : 'flex items-center gap-3 rounded-lg px-3 py-2.5 min-h-[44px] text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-50' }}"
            href="{{ route('admin.manage-reports') }}"
          >
            <span class="material-symbols-outlined !text-xl">bar_chart</span>
            <span class="text-sm font-medium">Báo cáo &amp; Thống kê</span>
          </a>
          <a
            class="{{ request()->routeIs('admin.manage-contacts')
                ? 'flex items-center gap-3 rounded-lg bg-primary/10 px-3 py-2.5 min-h-[44px] text-primary dark:bg-primary/20'
                : 'flex items-center gap-3 rounded-lg px-3 py-2.5 min-h-[44px] text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-50' }}"
            href="{{ route('admin.manage-contacts') }}"
          >
            <span class="material-symbols-outlined !text-xl">mail</span>
            <span class="text-sm font-medium">Tin nhắn Liên hệ</span>
          </a>
        </nav>

        <div class="mt-auto p-4 border-t border-slate-200 dark:border-slate-800">
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button
              type="submit"
              class="w-full flex items-center gap-3 rounded-lg px-3 py-2.5 min-h-[44px] text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-50 text-left"
              style="background: none; border: none;"
            >
              <span class="material-symbols-outlined !text-xl">logout</span>
              <span class="text-sm font-medium">Đăng xuất</span>
            </button>
          </form>
        </div>
      </aside>

      <div class="flex flex-1 flex-col min-w-0">
        <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-850 px-4 sm:px-6">
          <div class="flex items-center gap-3 min-w-0">
            <button
              type="button"
              id="adminSidebarToggle"
              aria-label="Mở thanh điều hướng"
              aria-expanded="false"
              class="lg:hidden flex items-center justify-center min-h-[44px] min-w-[44px] rounded-lg text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 shrink-0"
            >
              <span class="material-symbols-outlined">menu</span>
            </button>
            <h2 class="text-base sm:text-xl font-semibold truncate">
                @yield('page-title', 'Tổng quan')
            </h2>
          </div>

          <div class="flex items-center gap-2 sm:gap-3 shrink-0">
            @include('partials.theme-toggle')
            @include('partials.lang-toggle')
            <button type="button" aria-label="Thông báo" class="flex items-center justify-center min-h-[44px] min-w-[44px] rounded-full text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">
              <span class="material-symbols-outlined">notifications</span>
            </button>
            <div class="relative">
              <button type="button" id="adminMenuBtn" class="flex items-center gap-2 sm:gap-3 cursor-pointer rounded-lg p-1 hover:bg-slate-100 dark:hover:bg-slate-800">
                <img
                  alt="Admin avatar"
                  class="h-9 w-9 rounded-full object-cover shrink-0"
                  src="{{ Auth::user()->avatar_url }}"
                  onerror="this.onerror=null;this.src='{{ asset('images/default-avatar.jpg') }}'"
                />
                <div class="hidden sm:block text-right">
                  <p class="text-sm font-medium max-w-[140px] truncate">{{ Auth::user()->name }}</p>
                  <p class="text-xs text-primary font-semibold">Quản trị viên</p>
                </div>
                <span class="material-symbols-outlined text-slate-600 dark:text-slate-400">
                  expand_more
                </span>
              </button>

              <div
                id="adminDropdown"
                class="absolute right-0 mt-2 w-44 bg-white dark:bg-slate-800 shadow-lg rounded-lg border border-slate-200 dark:border-slate-700 z-50 hidden overflow-hidden"
              >
                <a
                  href="{{ route('admin.settings') }}"
                  class="block px-4 py-2.5 text-sm hover:bg-slate-100 dark:hover:bg-slate-700"
                >
                  Cài đặt
                </a>
                <a
                  href="{{ route('password.change') }}"
                  class="block px-4 py-2.5 text-sm hover:bg-slate-100 dark:hover:bg-slate-700"
                >
                    Đổi mật khẩu
                </a>

                <form action="{{ route('logout') }}" method="POST">
                  @csrf
                  <button
                    type="submit"
                    class="w-full text-left px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30"
                  >
                    Đăng xuất
                  </button>
                </form>
              </div>
            </div>
          </div>
        </header>

        <main class="flex-1 overflow-y-auto p-4 sm:p-6">
          @yield('content')
        </main>
      </div>
    </div>

    @stack('toast-scripts')
    @stack('scripts')

    <script>
      document.addEventListener("DOMContentLoaded", function () {
        const btn = document.getElementById("adminMenuBtn");
        const dropdown = document.getElementById("adminDropdown");
        const sidebar = document.getElementById("adminSidebar");
        const backdrop = document.getElementById("adminSidebarBackdrop");
        const toggleBtn = document.getElementById("adminSidebarToggle");
        const closeBtn = document.getElementById("adminSidebarClose");

        if (btn && dropdown) {
          btn.addEventListener("click", function (e) {
            e.stopPropagation();
            dropdown.classList.toggle("hidden");
          });
          document.addEventListener("click", function (event) {
            if (!btn.contains(event.target) && !dropdown.contains(event.target)) {
              dropdown.classList.add("hidden");
            }
          });
        }

        if (sidebar && backdrop && toggleBtn) {
          const setSidebarOpen = (open) => {
            sidebar.classList.toggle("-translate-x-full", !open);
            backdrop.classList.toggle("hidden", !open);
            toggleBtn.setAttribute("aria-expanded", open ? "true" : "false");
          };

          toggleBtn.addEventListener("click", () => setSidebarOpen(sidebar.classList.contains("-translate-x-full")));
          if (closeBtn) closeBtn.addEventListener("click", () => setSidebarOpen(false));
          backdrop.addEventListener("click", () => setSidebarOpen(false));
          document.addEventListener("keydown", (e) => {
            if (e.key === "Escape") {
              setSidebarOpen(false);
              if (dropdown) dropdown.classList.add("hidden");
            }
          });
        }
      });
    </script>
  </body>
</html>
