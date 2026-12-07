<!DOCTYPE html>
<html class="dark" lang="vi">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0, viewport-fit=cover" name="viewport" />
    <meta name="theme-color" content="#101922" />
    <title>HealthBooker | Quên Mật Khẩu</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}" />
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}" />
    @include('partials.theme-init')
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    @if(config('services.turnstile.site_key'))
      <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif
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
  </head>
  <body class="bg-background-light dark:bg-background-dark font-display">
    <div class="fixed top-4 right-4 z-50 flex items-center gap-2">
      @include('partials.lang-toggle', ['class' => 'flex items-center justify-center min-h-[42px] min-w-[46px] px-3 rounded-full border border-slate-200 dark:border-slate-700 bg-white/90 dark:bg-slate-800/90 backdrop-blur text-slate-700 dark:text-slate-200 text-xs font-bold tracking-wide shadow-sm hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors cursor-pointer'])
      @include('partials.theme-toggle', ['class' => 'flex items-center justify-center min-h-[42px] min-w-[42px] rounded-full border border-slate-200 dark:border-slate-700 bg-white/90 dark:bg-slate-800/90 backdrop-blur text-slate-700 dark:text-slate-200 shadow-sm hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors cursor-pointer'])
    </div>

    @php
      $isStep2 = session('otp_step') == 2 || old('otp_step') == '2';
      $prefillEmail = session('otp_email', old('email', ''));
      $cooldownSeconds = (int) session('otp_cooldown', 0);
    @endphp

    <div class="relative flex h-auto min-h-screen w-full flex-col group/design-root overflow-x-hidden">
      <div class="layout-container flex h-full grow flex-col">
        <div class="px-4 sm:px-8 md:px-12 lg:px-20 xl:px-40 flex flex-1 justify-center items-center py-8">
          <div class="layout-content-container flex flex-col max-w-[430px] w-full flex-1">
            <div class="flex flex-col items-center justify-center gap-5 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 md:p-8 shadow-sm">
              <div class="flex flex-col items-center gap-4 text-center">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                  <div class="size-8 text-primary shrink-0">
                    <svg fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                      <g clip-path="url(#clip0_6_330)">
                        <path
                          clip-rule="evenodd"
                          d="M24 0.757355L47.2426 24L24 47.2426L0.757355 24L24 0.757355ZM21 35.7574V12.2426L9.24264 24L21 35.7574Z"
                          fill="currentColor"
                          fill-rule="evenodd"
                        ></path>
                      </g>
                      <defs>
                        <clipPath id="clip0_6_330">
                          <rect fill="white" height="48" width="48"></rect>
                        </clipPath>
                      </defs>
                    </svg>
                  </div>
                  <h1 class="text-slate-900 dark:text-slate-50 text-2xl font-bold">
                    HealthBooker
                  </h1>
                </a>
                <div class="flex flex-col gap-1.5">
                  <h2
                    class="text-slate-800 dark:text-slate-200 text-lg font-semibold tracking-[-0.015em]"
                    data-i18n-vi="{{ $isStep2 ? 'Nhập mã OTP & Mật khẩu mới' : 'Quên mật khẩu?' }}"
                    data-i18n-en="{{ $isStep2 ? 'Enter OTP & New Password' : 'Forgot password?' }}"
                  >
                    {{ $isStep2 ? 'Nhập mã OTP & Mật khẩu mới' : 'Quên mật khẩu?' }}
                  </h2>
                  <p
                    class="text-slate-600 dark:text-slate-400 text-sm font-normal leading-normal"
                    data-i18n-vi="{{ $isStep2 ? 'Nhập mã OTP 6 chữ số đã gửi về email của bạn (hiệu lực 10 phút) cùng mật khẩu mới.' : 'Nhập email của bạn để nhận mã OTP 6 chữ số đặt lại mật khẩu.' }}"
                    data-i18n-en="{{ $isStep2 ? 'Enter the 6-digit OTP sent to your email (valid for 10 minutes) and your new password.' : 'Enter your email address to receive a 6-digit OTP code to reset your password.' }}"
                  >
                    {{ $isStep2
                        ? 'Nhập mã OTP 6 chữ số đã gửi về email của bạn (hiệu lực 10 phút) cùng mật khẩu mới.'
                        : 'Nhập email của bạn để nhận mã OTP 6 chữ số đặt lại mật khẩu.' }}
                  </p>
                </div>
              </div>

              @if (session('success'))
                <div class="w-full rounded-lg border border-emerald-200 bg-emerald-50 p-3.5 text-sm text-emerald-700 dark:border-emerald-800 dark:bg-emerald-900/20 dark:text-emerald-300">
                  {{ session('success') }}
                </div>
              @endif

              @if ($errors->any())
                <div class="w-full rounded-lg border border-red-200 bg-red-50 p-3.5 text-sm text-red-700 dark:border-red-800 dark:bg-red-900/20 dark:text-red-400">
                  <ul class="list-disc pl-4 space-y-1">
                    @foreach ($errors->all() as $error)
                      <li>{{ $error }}</li>
                    @endforeach
                  </ul>
                </div>
              @endif

              @if (!$isStep2)
                <form id="otpRequestForm" method="POST" action="{{ route('password.email') }}" class="flex w-full flex-col gap-4">
                  @csrf
                  <input type="hidden" name="lang" id="otp-req-lang" value="vi" />
                  <div class="flex flex-col gap-1.5">
                    <label class="text-slate-700 dark:text-slate-300 text-sm font-medium leading-normal" for="email">
                      Email
                    </label>
                    <input
                      class="flex w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2.5 text-sm text-slate-900 dark:text-slate-50 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                      id="email"
                      placeholder="you@example.com"
                      type="email"
                      name="email"
                      autocomplete="email"
                      value="{{ $prefillEmail }}"
                      required
                    />
                  </div>

                  @if(config('services.turnstile.site_key'))
                    <div class="flex justify-center">
                      <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}" data-theme="auto"></div>
                    </div>
                  @endif

                  <button
                    type="submit"
                    class="flex cursor-pointer items-center justify-center rounded-lg h-10 px-4 w-full bg-primary text-slate-50 text-sm font-bold leading-normal tracking-[0.015em] hover:bg-primary/90 transition-colors"
                  >
                    <span data-i18n-vi="Gửi mã OTP" data-i18n-en="Send OTP Code">Gửi mã OTP</span>
                  </button>
                </form>
              @else
                <form id="otpResetForm" method="POST" action="{{ route('password.otp.reset') }}" class="flex w-full flex-col gap-4">
                  @csrf
                  <input type="hidden" name="otp_step" value="2" />

                  <div class="flex flex-col gap-1.5">
                    <label class="text-slate-700 dark:text-slate-300 text-sm font-medium leading-normal" for="otp-email">
                      Email
                    </label>
                    <input
                      class="flex w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2.5 text-sm text-slate-900 dark:text-slate-50 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                      id="otp-email"
                      placeholder="you@example.com"
                      type="email"
                      name="email"
                      autocomplete="email"
                      value="{{ $prefillEmail }}"
                      required
                    />
                  </div>

                  <div class="flex flex-col gap-1.5">
                    <label class="text-slate-700 dark:text-slate-300 text-sm font-medium leading-normal" for="otp-code" data-i18n-vi="Mã OTP (6 chữ số)" data-i18n-en="6-Digit OTP Code">
                      Mã OTP (6 chữ số)
                    </label>
                    <input
                      class="flex w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2.5 text-center font-mono text-lg font-bold tracking-[0.4em] text-slate-900 dark:text-slate-50 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                      id="otp-code"
                      name="otp"
                      type="text"
                      inputmode="numeric"
                      pattern="[0-9]{6}"
                      maxlength="6"
                      autocomplete="one-time-code"
                      placeholder="000000"
                      required
                    />
                  </div>

                  <div class="flex flex-col gap-1.5">
                    <label class="text-slate-700 dark:text-slate-300 text-sm font-medium leading-normal" for="otp-new-password" data-i18n-vi="Mật khẩu mới (tối thiểu 6 ký tự)" data-i18n-en="New password (min 6 characters)">
                      Mật khẩu mới (tối thiểu 6 ký tự)
                    </label>
                    <div class="relative">
                      <input
                        class="flex w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2.5 pr-10 text-sm text-slate-900 dark:text-slate-50 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                        id="otp-new-password"
                        name="password"
                        type="password"
                        minlength="6"
                        autocomplete="new-password"
                        placeholder="••••••••"
                        required
                      />
                      <button
                        type="button"
                        data-password-toggle
                        data-target="otp-new-password"
                        onclick="window.hbTogglePassword(this)"
                        aria-pressed="false"
                        aria-label="Hiện mật khẩu"
                        class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer"
                      >
                        <span data-eye-icon class="material-symbols-outlined text-[20px]">visibility_off</span>
                      </button>
                    </div>
                  </div>

                  <div class="flex flex-col gap-1.5">
                    <label class="text-slate-700 dark:text-slate-300 text-sm font-medium leading-normal" for="otp-confirm-password" data-i18n-vi="Xác nhận mật khẩu mới" data-i18n-en="Confirm new password">
                      Xác nhận mật khẩu mới
                    </label>
                    <div class="relative">
                      <input
                        class="flex w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2.5 pr-10 text-sm text-slate-900 dark:text-slate-50 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                        id="otp-confirm-password"
                        name="password_confirmation"
                        type="password"
                        minlength="6"
                        autocomplete="new-password"
                        placeholder="••••••••"
                        required
                      />
                      <button
                        type="button"
                        data-password-toggle
                        data-target="otp-confirm-password"
                        onclick="window.hbTogglePassword(this)"
                        aria-pressed="false"
                        aria-label="Hiện mật khẩu"
                        class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer"
                      >
                        <span data-eye-icon class="material-symbols-outlined text-[20px]">visibility_off</span>
                      </button>
                    </div>
                  </div>

                  <button
                    type="submit"
                    class="flex cursor-pointer items-center justify-center rounded-lg h-10 px-4 w-full bg-primary text-slate-50 text-sm font-bold leading-normal tracking-[0.015em] hover:bg-primary/90 transition-colors"
                  >
                    <span data-i18n-vi="Xác nhận & Đặt lại mật khẩu" data-i18n-en="Verify & Reset Password">Xác nhận & Đặt lại mật khẩu</span>
                  </button>
                </form>

                <div class="flex items-center justify-between w-full text-xs text-slate-500 dark:text-slate-400 pt-1">
                  <a href="{{ route('forgot-password') }}" class="hover:text-primary font-medium" data-i18n-vi="Đổi email / Gửi lại mã" data-i18n-en="Change email / Resend code">
                    Đổi email / Gửi lại mã
                  </a>
                  @if($cooldownSeconds > 0)
                    <span id="otpCooldownText" data-seconds="{{ $cooldownSeconds }}">Gửi lại sau {{ $cooldownSeconds }}s</span>
                  @endif
                </div>
              @endif

              <a
                class="flex items-center gap-2 text-slate-600 dark:text-slate-400 hover:text-primary dark:hover:text-primary text-sm font-medium"
                href="{{ route('login') }}"
              >
                <span class="material-symbols-outlined !text-base">arrow_back</span>
                <span data-i18n-vi="Quay lại trang đăng nhập" data-i18n-en="Back to login">Quay lại trang đăng nhập</span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script>
      (function () {
        var reqForm = document.getElementById('otpRequestForm');
        var langInput = document.getElementById('otp-req-lang');
        if (reqForm && langInput) {
          reqForm.addEventListener('submit', function () {
            langInput.value = typeof window.hbGetLang === 'function' ? window.hbGetLang() : 'vi';
          });
        }

        var cooldownEl = document.getElementById('otpCooldownText');
        if (cooldownEl) {
          var remaining = parseInt(cooldownEl.getAttribute('data-seconds') || '0', 10);
          var timer = setInterval(function () {
            remaining -= 1;
            if (remaining <= 0) {
              clearInterval(timer);
              cooldownEl.textContent = '';
              return;
            }
            var lang = typeof window.hbGetLang === 'function' ? window.hbGetLang() : 'vi';
            cooldownEl.textContent = lang === 'en'
              ? 'Resend in ' + remaining + 's'
              : 'Gửi lại sau ' + remaining + 's';
          }, 1000);
        }
      })();
    </script>
  </body>
</html>
