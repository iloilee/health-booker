<!DOCTYPE html>
<html class="dark" lang="vi"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0, viewport-fit=cover" name="viewport"/>
<meta name="theme-color" content="#101922"/>
<title>HealthBooker | Đổi Mật Khẩu</title>
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}" />
<link rel="alternate icon" href="{{ asset('favicon.ico') }}" />
@include('partials.theme-init')
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<style>
        .material-symbols-outlined {
            font-variation-settings:
                'FILL' 0,
                'wght' 400,
                'GRAD' 0,
                'opsz' 24
        }
    </style>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#137fec",
                        "background-light": "#f6f7f8",
                        "background-dark": "#101922",
                    },
                    fontFamily: {
                        "display": ["Manrope", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-slate-800 dark:text-slate-200">
<div class="fixed top-4 right-4 z-50 flex items-center gap-2">
@include('partials.lang-toggle', ['class' => 'flex items-center justify-center min-h-[42px] min-w-[46px] px-3 rounded-full border border-slate-200 dark:border-slate-700 bg-white/90 dark:bg-slate-800/90 backdrop-blur text-slate-700 dark:text-slate-200 text-xs font-bold tracking-wide shadow-sm hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors cursor-pointer'])
@include('partials.theme-toggle', ['class' => 'flex items-center justify-center min-h-[42px] min-w-[42px] rounded-full border border-slate-200 dark:border-slate-700 bg-white/90 dark:bg-slate-800/90 backdrop-blur text-slate-700 dark:text-slate-200 shadow-sm hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors cursor-pointer'])
</div>
<div class="flex min-h-screen w-full items-center justify-center bg-slate-50 p-4 dark:bg-slate-900">
<div class="w-full max-w-md rounded-xl bg-white p-6 shadow-lg dark:bg-slate-800 sm:p-8">
<div class="mb-6 flex flex-col items-center text-center">
<div class="mb-4 flex items-center justify-center">
<a href="{{ route('home') }}" class="flex items-center gap-2.5">
    <div class="size-8 text-primary shrink-0">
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
    <h2 class="text-xl font-bold text-slate-900 dark:text-slate-50">HealthBooker</h2>
</a>
</div>
<h1 class="text-2xl font-bold text-slate-900 dark:text-slate-50">Đổi Mật Khẩu</h1>
<p class="mt-2 text-sm text-slate-600 dark:text-slate-400">Cập nhật mật khẩu của bạn để bảo vệ tài khoản.</p>
</div>
<form id="changePasswordForm" class="space-y-6" action="{{ route('password.update.auth') }}" method="POST">
    @csrf
    <div id="passwordMismatchError" class="hidden rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700 dark:border-red-800 dark:bg-red-900/20 dark:text-red-400"></div>
<div>
<label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300" for="current_password">
                        Mật khẩu hiện tại
                    </label>
<div class="relative">
<span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
<span class="material-symbols-outlined text-slate-400">lock</span>
</span>
<input class="block w-full rounded-lg border border-slate-300 bg-slate-50 p-2.5 pl-10 pr-10 text-slate-900 focus:border-primary focus:ring-primary dark:border-slate-600 dark:bg-slate-700 dark:text-white dark:placeholder-slate-400 dark:focus:border-primary dark:focus:ring-primary sm:text-sm" id="current_password" name="current_password" placeholder="••••••••" required autocomplete="current-password" type="password"/>
<button type="button" data-password-toggle data-target="current_password" onclick="window.hbTogglePassword(this)" aria-pressed="false" aria-label="Hiện mật khẩu" class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer">
<span data-eye-icon class="material-symbols-outlined text-[20px]">visibility_off</span>
</button>
</div>
</div>
<div>
<label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300" for="new_password">
                        Mật khẩu mới
                    </label>
<div class="relative">
<span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
<span class="material-symbols-outlined text-slate-400">key</span>
</span>
<input class="block w-full rounded-lg border border-slate-300 bg-slate-50 p-2.5 pl-10 pr-10 text-slate-900 focus:border-primary focus:ring-primary dark:border-slate-600 dark:bg-slate-700 dark:text-white dark:placeholder-slate-400 dark:focus:border-primary dark:focus:ring-primary sm:text-sm" id="new_password" name="new_password" placeholder="••••••••" required minlength="6" autocomplete="new-password" type="password"/>
<button type="button" data-password-toggle data-target="new_password" onclick="window.hbTogglePassword(this)" aria-pressed="false" aria-label="Hiện mật khẩu" class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer">
<span data-eye-icon class="material-symbols-outlined text-[20px]">visibility_off</span>
</button>
</div>
</div>
<div>
<label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300" for="new_password_confirmation">
                        Xác nhận mật khẩu mới
                    </label>
<div class="relative">
<span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
<span class="material-symbols-outlined text-slate-400">key</span>
</span>
<input class="block w-full rounded-lg border border-slate-300 bg-slate-50 p-2.5 pl-10 pr-10 text-slate-900 focus:border-primary focus:ring-primary dark:border-slate-600 dark:bg-slate-700 dark:text-white dark:placeholder-slate-400 dark:focus:border-primary dark:focus:ring-primary sm:text-sm" id="new_password_confirmation" name="new_password_confirmation" placeholder="••••••••" required minlength="6" autocomplete="new-password" type="password"/>
<button type="button" data-password-toggle data-target="new_password_confirmation" onclick="window.hbTogglePassword(this)" aria-pressed="false" aria-label="Hiện mật khẩu" class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer">
<span data-eye-icon class="material-symbols-outlined text-[20px]">visibility_off</span>
</button>
</div>
</div>
<div class="flex flex-col gap-4 pt-2">
<button class="flex w-full cursor-pointer items-center justify-center overflow-hidden rounded-lg bg-primary px-4 py-2.5 text-sm font-bold text-slate-50 transition-colors hover:bg-primary/90" type="submit">
<span class="truncate">Lưu thay đổi</span>
</button>
<a class="w-full rounded-lg px-4 py-2.5 text-center text-sm font-medium text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-700" href="{{ url()->previous() }}">Quay lại</a>
</div>
</form>
</div>
</div>

@include('components.toast', [
    'type' => 'success',
    'message' => session('success'),
    'redirect' => route('home') 
])

@include('components.toast', [
    'type' => 'error',
    'message' => $errors->first(),
    'redirect' => null 
])

<script>
document.getElementById('changePasswordForm')?.addEventListener('submit', function (e) {
    var np = document.getElementById('new_password');
    var cp = document.getElementById('new_password_confirmation');
    var err = document.getElementById('passwordMismatchError');
    if (np && cp && np.value !== cp.value) {
        e.preventDefault();
        if (err) {
            var lang = typeof window.hbGetLang === 'function' ? window.hbGetLang() : 'vi';
            err.textContent = lang === 'en'
                ? 'Confirmation password does not match.'
                : 'Mật khẩu xác nhận không khớp.';
            err.classList.remove('hidden');
        }
        cp.focus();
    } else if (err) {
        err.classList.add('hidden');
    }
});
</script>
</body></html>