<!DOCTYPE html>
<html class="dark" lang="vi">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0, viewport-fit=cover" name="viewport" />
    <meta name="theme-color" content="#101922" />
    <title>HealthBooker | Đăng nhập</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}" />
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}" />
    @include('partials.theme-init')
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    @if(config('services.turnstile.site_key'))
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,0..200" rel="stylesheet" />
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#137fec",
                        "background-light": "#f6f7f8",
                        "background-dark": "#101922",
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
    <style>
        .material-symbols-outlined {
            font-variation-settings: "FILL" 0, "wght" 400, "GRAD" 0, "opsz" 24;
        }
    </style>
</head>
<body class="font-display">
<div class="fixed top-4 right-4 z-50 flex items-center gap-2">
    @include('partials.lang-toggle', ['class' => 'flex items-center justify-center min-h-[42px] min-w-[46px] px-3 rounded-full border border-slate-200 dark:border-slate-700 bg-white/90 dark:bg-slate-800/90 backdrop-blur text-slate-700 dark:text-slate-200 text-xs font-bold tracking-wide shadow-sm hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors cursor-pointer'])
    @include('partials.theme-toggle', ['class' => 'flex items-center justify-center min-h-[42px] min-w-[42px] rounded-full border border-slate-200 dark:border-slate-700 bg-white/90 dark:bg-slate-800/90 backdrop-blur text-slate-700 dark:text-slate-200 shadow-sm hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors cursor-pointer'])
</div>
<div class="relative flex h-auto min-h-screen w-full flex-col bg-background-light dark:bg-background-dark group/design-root overflow-x-hidden">
    <div class="layout-container flex h-full grow flex-col">
        <div class="flex flex-1">
            <div class="flex w-full min-h-screen">
                <div class="hidden lg:flex lg:w-3/5">
                    <div class="w-full bg-center bg-no-repeat bg-cover"
                         data-alt="A friendly doctor smiling in a modern and clean hospital environment."
                         style="background-image: url('{{ asset('images/site/login-banner.jpg') }}');"></div>
                </div>
                <div class="w-full lg:w-2/5 flex flex-col justify-center items-center bg-background-light dark:bg-background-dark p-6 sm:p-12">
                    <div class="w-full max-w-md flex flex-col gap-8">
                        <div class="flex flex-col items-start gap-1">
                            <a class="flex items-center gap-2 text-primary dark:text-white" href="{{ route('home') }}">
                                <div class="size-6 text-primary">
                                    <svg fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                                        <g clip-path="url(#clip0_6_330)">
                                            <path clip-rule="evenodd" d="M24 0.757355L47.2426 24L24 47.2426L0.757355 24L24 0.757355ZM21 35.7574V12.2426L9.24264 24L21 35.7574Z" fill="currentColor" fill-rule="evenodd"></path>
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_6_330">
                                                <rect fill="white" height="48" width="48"></rect>
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </div>
                                <span class="text-2xl font-bold text-[#0d141b] dark:text-gray-100">HealthBooker</span>
                            </a>
                        </div>

                        <form method="POST" action="{{ route('login.submit') }}" class="flex flex-col gap-4">
                            @csrf
                            <div class="flex w-full flex-col gap-2 sm:gap-3">
                                <p class="text-[#0d141b] dark:text-white text-3xl sm:text-4xl font-black leading-tight tracking-[-0.033em]">Chào mừng trở lại</p>
                                <p class="text-[#4c739a] dark:text-gray-400 text-base font-normal leading-normal">
                                    Đăng nhập vào tài khoản của bạn để tiếp tục.
                                </p>
                            </div>

                            @if (session('success'))
                                <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-3.5 text-sm text-emerald-700 dark:border-emerald-800 dark:bg-emerald-900/20 dark:text-emerald-300">
                                    {{ session('success') }}
                                </div>
                            @endif

                            @if (session('error'))
                                <div class="rounded-lg border border-red-200 bg-red-50 p-3.5 text-sm text-red-700 dark:border-red-800 dark:bg-red-900/20 dark:text-red-400">
                                    {{ session('error') }}
                                </div>
                            @endif

                            <label class="flex flex-col min-w-40 flex-1">
                                <p class="text-[#0d141b] dark:text-gray-200 text-base font-medium leading-normal pb-2">
                                    Email
                                </p>
                                <input
                                    type="email"
                                    name="email"
                                    autocomplete="email"
                                    required
                                    class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-[#0d141b] dark:text-white focus:outline-0 focus:ring-0 border border-[#cfdbe7] dark:border-gray-600 bg-background-light dark:bg-gray-800 focus:border-primary h-14 placeholder:text-[#4c739a] dark:placeholder-gray-500 p-[15px] text-base font-normal leading-normal"
                                    placeholder="you@example.com"
                                    value="{{ old('email') }}"
                                />
                            </label>

                            <label class="flex flex-col min-w-40 flex-1">
                                <p class="text-[#0d141b] dark:text-gray-200 text-base font-medium leading-normal pb-2" data-i18n-vi="Mật khẩu" data-i18n-en="Password">Mật khẩu</p>
                                <div class="flex w-full flex-1 items-stretch rounded-lg">
                                    <input
                                        type="password"
                                        name="password"
                                        id="password-input"
                                        autocomplete="current-password"
                                        required
                                        class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-[#0d141b] dark:text-white focus:outline-0 focus:ring-0 border border-[#cfdbe7] dark:border-gray-600 bg-background-light dark:bg-gray-800 focus:border-primary h-14 placeholder:text-[#4c739a] dark:placeholder-gray-500 p-[15px] rounded-r-none border-r-0 pr-2 text-base font-normal leading-normal"
                                        placeholder="••••••••"
                                    />
                                    <button type="button" data-password-toggle data-target="password-input" onclick="window.hbTogglePassword(this)" aria-pressed="false" aria-label="Hiện mật khẩu" class="text-[#4c739a] dark:text-gray-400 flex border border-[#cfdbe7] dark:border-gray-600 bg-background-light dark:bg-gray-800 items-center justify-center pr-[15px] rounded-r-lg border-l-0 hover:text-[#0d141b] dark:hover:text-white transition-colors cursor-pointer">
                                        <span data-eye-icon class="material-symbols-outlined">visibility_off</span>
                                    </button>
                                </div>
                            </label>

                            @if($errors->any())
                                <p class="text-red-500">{{ $errors->first() }}</p>
                            @endif

                            @if(config('services.turnstile.site_key'))
                                <div class="flex justify-center">
                                    <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}" data-theme="auto"></div>
                                </div>
                            @endif

                            <button type="submit" class="flex items-center justify-center w-full h-14 px-6 rounded-lg bg-primary text-white text-base font-bold transition-colors hover:bg-primary/90">
                                Đăng nhập
                            </button>

                            <a class="text-right text-primary text-sm font-normal leading-normal hover:underline" href="{{ route('forgot-password') }}">Quên mật khẩu?</a>
                        </form>

                        <!-- OR LOGIN -->
                        <div class="flex items-center gap-4">
                            <hr class="flex-grow border-t border-[#cfdbe7] dark:border-gray-600" />
                            <span class="text-sm text-[#4c739a] dark:text-gray-400">Hoặc đăng nhập với</span>
                            <hr class="flex-grow border-t border-[#cfdbe7] dark:border-gray-600" />
                        </div>

                        <div class="w-full">
                            <a href="{{ route('google.login') }}" class="flex items-center justify-center w-full h-14 px-4 gap-3 rounded-lg border border-[#cfdbe7] dark:border-gray-600 text-[#0d141b] dark:text-white bg-background-light dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="M22.578 12.245c0-.82-.072-1.616-.21-2.383h-9.804v4.505h5.62a4.803 4.803 0 0 1-2.084 3.15v2.923h3.758c2.199-2.025 3.465-5.044 3.465-8.195Z" fill="#4285F4"/>
                                    <path d="M12.564 23c3.245 0 5.952-1.078 7.936-2.915l-3.758-2.923c-1.08.72-2.457 1.15-4.178 1.15-3.208 0-5.915-2.17-6.885-5.065H1.87v3.018A11.498 11.498 0 0 0 12.564 23Z" fill="#34A853"/>
                                    <path d="M5.68 14.168a6.943 6.943 0 0 1 0-4.336V6.814H1.87a11.498 11.498 0 0 0 0 10.372l3.81-3.018Z" fill="#FBBC05"/>
                                    <path d="M12.564 5.582c1.75 0 3.355.603 4.607 1.796l3.336-3.336C18.513 2.18 15.806 1 12.564 1A11.498 11.498 0 0 0 1.87 6.814l3.81 3.018c.97-2.895 3.677-5.065 6.884-5.065Z" fill="#EA4335"/>
                                </svg>
                                <span class="text-base font-semibold" data-i18n-vi="Tiếp tục với Google" data-i18n-en="Continue with Google">Tiếp tục với Google</span>
                            </a>
                        </div>

                        <p class="text-center text-[#4c739a] dark:text-gray-400 text-base font-normal">
                            Chưa có tài khoản?
                            <a class="font-bold text-primary hover:underline" href="{{ route('register') }}">Đăng ký ngay</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
