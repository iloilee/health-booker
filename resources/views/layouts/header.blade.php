<header class="sticky top-0 z-40 w-full border-b border-solid border-slate-200 dark:border-slate-700 bg-white/95 dark:bg-slate-900/95 backdrop-blur">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-3 text-slate-900 dark:text-slate-50 shrink-0">
            <div class="size-7 text-primary shrink-0">
                <svg fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <g clip-path="url(#clip0_6_330_header)">
                        <path clip-rule="evenodd" d="M24 0.757355L47.2426 24L24 47.2426L0.757355 24L24 0.757355ZM21 35.7574V12.2426L9.24264 24L21 35.7574Z" fill="currentColor" fill-rule="evenodd"></path>
                    </g>
                    <defs>
                        <clipPath id="clip0_6_330_header">
                            <rect fill="white" height="48" width="48"></rect>
                        </clipPath>
                    </defs>
                </svg>
            </div>
            <h2 class="text-slate-900 dark:text-slate-50 text-lg font-bold leading-tight tracking-[-0.015em]">
                HealthBooker
            </h2>
        </a>

        <div class="hidden lg:flex flex-1 justify-end items-center gap-8">
            <nav class="flex items-center gap-7" aria-label="Điều hướng chính">
                <a
                    class="{{ request()->routeIs('home')
                        ? 'text-primary text-sm font-bold leading-normal'
                        : 'text-slate-700 dark:text-slate-300 hover:text-primary dark:hover:text-primary font-medium' }} text-sm leading-normal transition-colors"
                    href="{{ route('home') }}"
                >
                    Trang chủ
                </a>
                @php
                    $showAppointmentBtn = Auth::check() && Auth::user()->roleId == 3;
                @endphp
                @if($showAppointmentBtn)
                    <a
                        class="{{ request()->routeIs('booking.index')
                            ? 'text-primary text-sm font-bold leading-normal'
                            : 'text-slate-700 dark:text-slate-300 hover:text-primary dark:hover:text-primary font-medium' }} text-sm leading-normal transition-colors"
                        href="{{ route('booking.index') }}"
                    >
                        Đặt lịch khám
                    </a>
                @endif
                <a
                    class="{{ request()->routeIs('gioithieu')
                        ? 'text-primary text-sm font-bold leading-normal'
                        : 'text-slate-700 dark:text-slate-300 hover:text-primary dark:hover:text-primary font-medium' }} text-sm leading-normal transition-colors"
                    href="{{ route('gioithieu') }}"
                >
                    Giới thiệu
                </a>
                <a
                    class="{{ request()->routeIs('chuyenkhoa')
                        ? 'text-primary text-sm font-bold leading-normal'
                        : 'text-slate-700 dark:text-slate-300 hover:text-primary dark:hover:text-primary font-medium' }} text-sm leading-normal transition-colors"
                    href="{{ route('chuyenkhoa') }}"
                >
                    Chuyên khoa
                </a>
                <a
                    class="{{ request()->routeIs('doctors.index')
                        ? 'text-primary text-sm font-bold leading-normal'
                        : 'text-slate-700 dark:text-slate-300 hover:text-primary dark:hover:text-primary font-medium' }} text-sm leading-normal transition-colors"
                    href="{{ route('doctors.index') }}"
                >
                    Bác sĩ
                </a>
                <a
                    class="{{ request()->routeIs('contact')
                        ? 'text-primary text-sm font-bold leading-normal'
                        : 'text-slate-700 dark:text-slate-300 hover:text-primary dark:hover:text-primary font-medium' }} text-sm leading-normal transition-colors"
                    href="{{ route('contact') }}"
                >
                    Liên hệ
                </a>
            </nav>

            @include('partials.theme-toggle')
            @include('partials.lang-toggle')

            @auth
                @php
                    $dashboardRoute = match(Auth::user()->roleId) {
                        2 => route('bacsilog'),
                        1 => route('admin.dashboard'),
                        3 => route('benhnhanlog'),
                        default => route('home')
                    };
                @endphp
                <div class="relative flex items-center">
                    <button type="button" id="doctorMenuBtn" class="flex items-center gap-2 rounded-lg px-2 py-1.5 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer">
                        <span class="text-sm font-bold text-slate-900 dark:text-slate-50 max-w-[160px] truncate">
                            {{ Auth::user()->name }}
                        </span>
                        <span class="material-symbols-outlined text-slate-600 dark:text-slate-400">
                            expand_more
                        </span>
                    </button>

                    <div id="doctorDropdown"
                        class="absolute right-0 top-full mt-2 w-48 bg-white dark:bg-slate-800 shadow-lg rounded-lg border border-slate-200 dark:border-slate-700 z-50 hidden overflow-hidden"
                    >
                        <a href="{{ $dashboardRoute }}"
                            class="block px-4 py-2.5 text-sm text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700">
                            Bảng điều khiển
                        </a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="w-full text-left px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30">
                                Đăng xuất
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a
                    href="{{ route('login') }}"
                    class="flex min-w-[84px] cursor-pointer items-center justify-center rounded-lg h-10 px-4 bg-primary text-slate-50 text-sm font-bold leading-normal tracking-[0.015em] hover:bg-primary/90 transition-colors"
                >
                    <span>Đăng nhập</span>
                </a>
            @endauth
        </div>

        <div class="flex items-center gap-1.5 lg:hidden">
            @include('partials.theme-toggle')
            @include('partials.lang-toggle')
            <button
                type="button"
                id="mobileMenuBtn"
                aria-label="Mở menu điều hướng"
                aria-expanded="false"
                aria-controls="mobileNavDrawer"
                class="flex items-center justify-center min-h-[44px] min-w-[44px] rounded-lg text-slate-900 dark:text-slate-50 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
            >
                <span class="material-symbols-outlined" id="mobileMenuIcon">menu</span>
            </button>
        </div>
    </div>

    <div id="mobileNavDrawer" class="hidden lg:hidden border-t border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-3 space-y-1 shadow-lg">
        <a href="{{ route('home') }}"
           class="flex items-center min-h-[44px] px-3 rounded-lg text-sm {{ request()->routeIs('home') ? 'bg-primary/10 text-primary font-bold' : 'text-slate-700 dark:text-slate-200 font-medium hover:bg-slate-100 dark:hover:bg-slate-800' }}">
            Trang chủ
        </a>
        @if(Auth::check() && Auth::user()->roleId == 3)
            <a href="{{ route('booking.index') }}"
               class="flex items-center min-h-[44px] px-3 rounded-lg text-sm {{ request()->routeIs('booking.index') ? 'bg-primary/10 text-primary font-bold' : 'text-slate-700 dark:text-slate-200 font-medium hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                Đặt lịch khám
            </a>
        @endif
        <a href="{{ route('gioithieu') }}"
           class="flex items-center min-h-[44px] px-3 rounded-lg text-sm {{ request()->routeIs('gioithieu') ? 'bg-primary/10 text-primary font-bold' : 'text-slate-700 dark:text-slate-200 font-medium hover:bg-slate-100 dark:hover:bg-slate-800' }}">
            Giới thiệu
        </a>
        <a href="{{ route('chuyenkhoa') }}"
           class="flex items-center min-h-[44px] px-3 rounded-lg text-sm {{ request()->routeIs('chuyenkhoa') ? 'bg-primary/10 text-primary font-bold' : 'text-slate-700 dark:text-slate-200 font-medium hover:bg-slate-100 dark:hover:bg-slate-800' }}">
            Chuyên khoa
        </a>
        <a href="{{ route('doctors.index') }}"
           class="flex items-center min-h-[44px] px-3 rounded-lg text-sm {{ request()->routeIs('doctors.index') ? 'bg-primary/10 text-primary font-bold' : 'text-slate-700 dark:text-slate-200 font-medium hover:bg-slate-100 dark:hover:bg-slate-800' }}">
            Bác sĩ
        </a>
        <a href="{{ route('contact') }}"
           class="flex items-center min-h-[44px] px-3 rounded-lg text-sm {{ request()->routeIs('contact') ? 'bg-primary/10 text-primary font-bold' : 'text-slate-700 dark:text-slate-200 font-medium hover:bg-slate-100 dark:hover:bg-slate-800' }}">
            Liên hệ
        </a>

        <div class="pt-2 mt-2 border-t border-slate-200 dark:border-slate-700">
            <div class="flex items-center gap-2 pb-2">
                @include('partials.theme-toggle')
                @include('partials.lang-toggle')
            </div>

            @auth
                @php
                    $mobileDashboardRoute = match(Auth::user()->roleId) {
                        2 => route('bacsilog'),
                        1 => route('admin.dashboard'),
                        3 => route('benhnhanlog'),
                        default => route('home')
                    };
                @endphp
                <div class="px-3 py-2 text-xs font-semibold text-slate-500 dark:text-slate-400">
                    {{ Auth::user()->name }}
                </div>
                <a href="{{ $mobileDashboardRoute }}"
                   class="flex items-center min-h-[44px] px-3 rounded-lg text-sm font-semibold text-primary hover:bg-primary/10">
                    Bảng điều khiển
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center min-h-[44px] px-3 rounded-lg text-left text-sm font-semibold text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30">
                        Đăng xuất
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                   class="flex items-center justify-center min-h-[44px] w-full rounded-lg bg-primary text-white text-sm font-bold hover:bg-primary/90 transition-colors">
                    Đăng nhập
                </a>
            @endauth
        </div>
    </div>
</header>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const btn = document.getElementById("doctorMenuBtn");
        const menu = document.getElementById("doctorDropdown");
        const mobileBtn = document.getElementById("mobileMenuBtn");
        const mobileDrawer = document.getElementById("mobileNavDrawer");
        const mobileIcon = document.getElementById("mobileMenuIcon");

        if (btn && menu) {
            btn.addEventListener("click", (e) => {
                e.stopPropagation();
                menu.classList.toggle("hidden");
            });
            document.addEventListener("click", (e) => {
                if (!btn.contains(e.target) && !menu.contains(e.target)) {
                    menu.classList.add("hidden");
                }
            });
        }

        if (mobileBtn && mobileDrawer) {
            const setMobileOpen = (open) => {
                mobileDrawer.classList.toggle("hidden", !open);
                mobileBtn.setAttribute("aria-expanded", open ? "true" : "false");
                if (mobileIcon) mobileIcon.textContent = open ? "close" : "menu";
            };
            mobileBtn.addEventListener("click", (e) => {
                e.stopPropagation();
                setMobileOpen(mobileDrawer.classList.contains("hidden"));
            });
            document.addEventListener("click", (e) => {
                if (!mobileDrawer.classList.contains("hidden") && !mobileBtn.contains(e.target) && !mobileDrawer.contains(e.target)) {
                    setMobileOpen(false);
                }
            });
            document.addEventListener("keydown", (e) => {
                if (e.key === "Escape") {
                    setMobileOpen(false);
                    if (menu) menu.classList.add("hidden");
                }
            });
        }
    });
</script>
