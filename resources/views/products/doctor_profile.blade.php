<!DOCTYPE html>

<html class="dark" lang="vi"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0, viewport-fit=cover" name="viewport"/>
<meta name="theme-color" content="#101922"/>
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}"/>
<link rel="alternate icon" href="{{ asset('favicon.ico') }}"/>
<title>HealthBooker | Chỉnh sửa Hồ sơ Bác sĩ</title>
@include('partials.theme-init')
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
  <script>
  tailwind.config = {
    darkMode: "class",
    theme: {
      extend: {
        colors: {
          primary: "#137fec",
          "background-light": "#f6f7f8",
          "background-dark": "#101922",
          success: "#22c55e",
          warning: "#f59e0b",
          'hb-blue': '#0D6EFD',
            'hb-blue-dark': '#0B5ED7',
            'hb-light-gray': '#F0F2F5',
            'hb-text-primary': '#212529',
            'hb-text-secondary': '#6C757D',
        },
        fontFamily: {
          display: ["Manrope", "sans-serif"],
        }
      },
    },
  };
</script>
<style>
  input:disabled, select:disabled, textarea:disabled {
    background-color: #f5f5f5 !important;
    cursor: not-allowed !important;
    opacity: 0.7 !important;
  }
  
  input:not(:disabled), select:not(:disabled), textarea:not(:disabled) {
    background-color: #ffffff !important;
    cursor: text !important;
    opacity: 1 !important;
    border-color: #0D6EFD !important;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1) !important;
    transition: all 0.3s ease !important;
  }
  
  [data-purpose="professional-information-card"] {
    opacity: 0.7;
    background-color: rgba(245, 245, 245, 0.3);
  }

  html.dark [data-purpose="personal-information-card"],
  html.dark [data-purpose="professional-information-card"],
  html.dark [data-purpose="patient-reviews-card"] {
    background-color: #1e293b !important;
    color: #f8fafc;
  }

  html.dark .text-hb-text-primary { color: #f8fafc !important; }
  html.dark .text-hb-text-secondary { color: #94a3b8 !important; }

  html.dark input:disabled, html.dark select:disabled, html.dark textarea:disabled {
    background-color: #0f172a !important;
    color: #cbd5e1 !important;
    border-color: #334155 !important;
  }

  html.dark input:not(:disabled), html.dark select:not(:disabled), html.dark textarea:not(:disabled) {
    background-color: #0f172a !important;
    color: #f8fafc !important;
  }
</style>
</head>
<body class="font-display bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-50">
@if(session('success'))
    <div
        id="toast"
        class="fixed top-5 right-5 z-[999] max-w-xs rounded-lg bg-green-500 p-4 text-white shadow-lg opacity-0 transform translate-x-10 transition-all duration-500"
    >
        <div class="flex justify-between items-center">
            <span>{{ session('success') }}</span>
            <button onclick="closeToast()" class="ml-2 font-bold text-white">&times;</button>
        </div>
        <div class="mt-2 h-1 w-full bg-green-300 rounded">
            <div id="toast-progress" class="h-1 bg-white rounded w-full"></div>
        </div>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const toast = document.getElementById('toast');
            const progress = document.getElementById('toast-progress');
            const duration = 3000;
            let start = null;
            setTimeout(() => {
                toast.classList.remove('opacity-0', 'translate-x-10');
                toast.classList.add('opacity-100', 'translate-x-0');
            }, 100);
            function animateProgress(timestamp) {
                if (!start) start = timestamp;
                const elapsed = timestamp - start;
                const percent = Math.max(0, 100 - (elapsed / duration * 100));
                progress.style.width = percent + '%';

                if (elapsed < duration) {
                    requestAnimationFrame(animateProgress);
                }
            }
            requestAnimationFrame(animateProgress);
            setTimeout(() => closeToast(), duration);
            window.closeToast = function () {
                toast.classList.add('opacity-0', 'translate-x-10');
                setTimeout(() => toast.remove(), 500);
            }
        });
    </script>
@endif
<div class="min-h-screen" id="app-container">
<!-- BEGIN: MainHeader -->
<header
    class="border-b border-solid border-slate-200 dark:border-slate-800 bg-white dark:bg-background-dark sticky top-0 z-50"
>
    <div class="mx-auto max-w-screen-xl flex items-center justify-between whitespace-nowrap px-4 sm:px-6 lg:px-8 py-3">
    <div class="flex items-center gap-4 text-slate-900 dark:text-slate-50">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <div class="size-7 text-primary shrink-0">
                <svg fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                    <g clip-path="url(#clip0_6_330)">
                        <path clip-rule="evenodd"
                            d="M24 0.757355L47.2426 24L24 47.2426L0.757355 24L24 0.757355ZM21 35.7574V12.2426L9.24264 24L21 35.7574Z"
                            fill="currentColor" fill-rule="evenodd"></path>
                    </g>
                    <defs>
                        <clipPath id="clip0_6_330">
                            <rect fill="white" height="48" width="48"></rect>
                        </clipPath>
                    </defs>
                </svg>
            </div>
            <h2 class="text-lg font-bold leading-tight tracking-[-0.015em]">
                HealthBooker
            </h2>
        </a>

        <div class="hidden md:flex ml-6">
            <div class="flex items-center gap-6">
                <a class="text-slate-900 dark:text-slate-300 text-sm font-medium leading-normal hover:text-primary dark:hover:text-primary" href="{{ route('bacsilog') }}">Tổng quan</a>
                <a class="text-primary text-sm font-bold leading-normal"
                    href="#">Hồ sơ Bác sĩ</a>
            </div>
        </div>
    </div>

    <div class="hidden md:flex flex-1 justify-end items-center gap-3">
        @include('partials.theme-toggle')
        @include('partials.lang-toggle')
        <button
            class="flex items-center justify-center size-10 rounded-full text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800">
            <span class="material-symbols-outlined">notifications</span>
        </button>

        <div class="relative">
            <div id="doctorMenuBtn" class="flex items-center gap-3 cursor-pointer">
                <img src="{{ $doctor->user->avatar_url }}" onerror="this.onerror=null;this.src='{{ asset('images/default-avatar.jpg') }}'" class="w-10 h-10 rounded-full object-cover">
                <div class="text-sm">
                    <p class="font-bold text-slate-900 dark:text-slate-50">{{ $doctor->user->name }}</p>
                    <p class="text-slate-500 dark:text-slate-400">{{ $doctor->specialization->name }}</p>
                </div>
                <span class="material-symbols-outlined text-slate-600 dark:text-slate-400">expand_more</span>
            </div>

            <div id="doctorDropdown"
                class="absolute right-0 mt-2 w-44 bg-white dark:bg-slate-800 shadow-lg rounded-lg border border-slate-200 dark:border-slate-700 hidden z-50">
                <a href="{{ route('doctor_profile') }}"
                    class="block px-4 py-2 text-sm hover:bg-slate-100 dark:hover:bg-slate-700">
                    Hồ sơ cá nhân
                </a>
                <a
                      href="{{ route('password.change') }}"
                      class="block px-4 py-2 text-sm hover:bg-slate-100 dark:hover:bg-slate-700"
                  >
                      Đổi mật khẩu
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30">
                        Đăng xuất
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="flex items-center gap-1.5 md:hidden">
        @include('partials.theme-toggle')
        @include('partials.lang-toggle')
        <button
            type="button"
            id="doctorMobileMenuBtn"
            aria-label="Mở menu bác sĩ"
            class="flex items-center justify-center size-11 rounded-lg text-slate-900 dark:text-slate-50 hover:bg-slate-100 dark:hover:bg-slate-800">
            <span class="material-symbols-outlined" id="doctorMobileMenuIcon">menu</span>
        </button>
    </div>
    </div>
    <div id="doctorMobileMenu" class="md:hidden hidden border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-background-dark px-4 py-3 space-y-1 shadow-lg">
        <div class="flex items-center gap-3 px-2 py-2 border-b border-slate-100 dark:border-slate-800 mb-2">
            <img src="{{ $doctor->user->avatar_url }}" onerror="this.onerror=null;this.src='{{ asset('images/default-avatar.jpg') }}'" class="w-10 h-10 rounded-full object-cover" alt="Avatar">
            <div class="min-w-0">
                <p class="text-sm font-bold text-slate-900 dark:text-slate-50 truncate">{{ $doctor->user->name }}</p>
                <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ $doctor->specialization->name }}</p>
            </div>
        </div>
        <a href="{{ route('bacsilog') }}" class="flex items-center min-h-[44px] px-3 rounded-lg text-slate-700 dark:text-slate-200 text-sm font-medium hover:bg-slate-100 dark:hover:bg-slate-800">Tổng quan</a>
        <a href="{{ route('doctor_profile') }}" class="flex items-center min-h-[44px] px-3 rounded-lg bg-primary/10 text-primary text-sm font-bold">Hồ sơ Bác sĩ</a>
        <a href="{{ route('password.change') }}" class="flex items-center min-h-[44px] px-3 rounded-lg text-slate-700 dark:text-slate-200 text-sm font-medium hover:bg-slate-100 dark:hover:bg-slate-800">Đổi mật khẩu</a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full flex items-center min-h-[44px] px-3 rounded-lg text-left text-sm font-semibold text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30">Đăng xuất</button>
        </form>
    </div>
</header>

<!-- END: MainHeader -->
<!-- BEGIN: MainContent -->
<main class="max-w-screen-xl mx-auto px-4 sm:px-6 py-6 sm:py-10">
@if(session('success'))
    <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
        {{ session('error') }}
    </div>
@endif
@if($errors->any())
    <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
        <ul class="list-disc pl-5 space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<!-- Page Title and Actions -->
<div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6">
<h2 class="font-bold text-hb-text-primary text-2xl sm:text-3xl">Chỉnh sửa Hồ sơ Bác sĩ</h2>
<div class="flex flex-wrap gap-2 sm:gap-3">
<button id="editBtn" class="bg-hb-blue hover:bg-hb-blue-dark text-white font-semibold py-2.5 px-4 min-h-[44px] rounded-lg">Chỉnh sửa</button> 
<button id="cancelBtn" class="hidden hover:bg-gray-300 text-gray-800 font-semibold py-2.5 px-4 min-h-[44px] rounded-lg transition-colors bg-gray-100">Hủy</button>
<button id="saveBtn" class="hidden bg-hb-blue hover:bg-hb-blue-dark text-white font-semibold py-2.5 px-4 min-h-[44px] rounded-lg transition-colors">Lưu thay đổi</button>
</div>
</div>
<!-- Main Grid Layout -->
  <form id="doctorProfileForm" method="POST" action="{{ route('doctor.profile.update') }}" enctype="multipart/form-data">
    @csrf
    @method('POST')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
<!-- BEGIN: LeftColumn -->
<div class="lg:col-span-2 space-y-6">
<!-- Card: Personal Information -->
<section class="bg-white rounded-xl p-5 sm:p-8 shadow" data-purpose="personal-information-card">
<h3 class="font-bold mb-6 text-xl">Thông tin cá nhân</h3>
<div class="space-y-6">
<div class="flex flex-col sm:flex-row items-center sm:items-start gap-4 sm:gap-6">
<!-- Profile Picture -->
<div class="relative flex-shrink-0">
<img id="avatarPreview" alt="Avatar bác sĩ" class="w-20 h-20 rounded-full object-cover" src="{{ $doctor->user->avatar_url }}" onerror="this.onerror=null;this.src='{{ asset('images/default-avatar.jpg') }}'"/>
<button type="button" id="avatarEditBtn" class="absolute bottom-0 right-0 bg-hb-blue text-white w-6 h-6 rounded-full flex items-center justify-center border-2 border-white hover:bg-blue-600 transition">
<i class="fas fa-pencil-alt text-xs"></i>
</button>
<input type="file" id="avatarInput" name="avatar" accept="image/*" class="hidden"/>
</div>
<!-- Full Name Field -->
<div class="flex-grow">
<label class="block text-sm text-hb-text-secondary mb-1 font-semibold" for="full-name">Họ và tên</label>
<input class="w-full border-gray-300 rounded-md shadow-sm focus:ring-hb-blue focus:border-hb-blue" id="full-name" name="name" type="text" value="{{  $doctor->user->name }}" disabled/>
</div>
</div>
<!-- Form grid for smaller fields -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div>
<label class="block text-sm text-hb-text-secondary mb-1 font-semibold" for="gender">Giới tính</label>
<select class="w-full border-gray-300 rounded-md shadow-sm focus:ring-hb-blue focus:border-hb-blue" id="gender" name="gender" disabled>
@php $currentGender = old('gender', $doctor->user->gender); @endphp
<option value="Nam" {{ $currentGender === 'Nam' ? 'selected' : '' }}>Nam</option>
<option value="Nữ" {{ $currentGender === 'Nữ' ? 'selected' : '' }}>Nữ</option>
<option value="Khác" {{ $currentGender === 'Khác' ? 'selected' : '' }}>Khác</option>
</select>
</div>
<div>
<label class="block text-sm text-hb-text-secondary mb-1 font-semibold" for="dob">Ngày sinh</label>
<div class="relative">
<input class="w-full border-gray-300 rounded-md shadow-sm focus:ring-hb-blue focus:border-hb-blue pr-10" id="dob" name="date_of_birth" type="date" value="{{ $doctor->date_of_birth ? $doctor->date_of_birth->format('Y-m-d') : '' }}" disabled/>
<span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
<i class="far fa-calendar-alt text-gray-400"></i>
</span>
</div>
</div>
<div>
<label class="block text-sm text-hb-text-secondary mb-1 font-semibold" for="phone">Số điện thoại</label>
<input class="w-full border-gray-300 rounded-md shadow-sm focus:ring-hb-blue focus:border-hb-blue" id="phone" name="phone" type="tel" value="{{ $doctor->user->phone }}" disabled/>
</div>
<div>
<label class="block text-sm text-hb-text-secondary mb-1 font-semibold" for="email">Email</label>
<input class="w-full border-gray-300 rounded-md shadow-sm focus:ring-hb-blue focus:border-hb-blue" id="email" name="email" type="email" value="{{ $doctor->user->email }}" disabled/>
</div>
</div>
<!-- Address Field -->
<div>
<label class="block text-sm text-hb-text-secondary mb-1 font-semibold" for="address">Địa chỉ</label>
<input class="w-full border-gray-300 rounded-md shadow-sm focus:ring-hb-blue focus:border-hb-blue" id="address" name="address" type="text" value="{{ $doctor->user->address }}" disabled/>
</div>
</div>
</section>
<!-- Card: Professional Information -->
<section class="bg-white rounded-xl p-8 shadow" data-purpose="professional-information-card">
<h3 class="font-bold mb-6 text-xl">Thông tin chuyên môn</h3>
<div class="space-y-6">
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div>
<label class="block text-sm text-hb-text-secondary mb-1 font-semibold" for="specialty">Chuyên khoa chính</label>
<input class="w-full border-gray-300 rounded-md shadow-sm focus:ring-hb-blue focus:border-hb-blue" id="specialty" type="text" value="{{ $doctor->specialization->name ?? '' }}" disabled/>
</div>
<div>
<label class="block text-sm text-hb-text-secondary mb-1 font-semibold" for="experience">Số năm kinh nghiệm</label>
<input class="w-full border-gray-300 rounded-md shadow-sm focus:ring-hb-blue focus:border-hb-blue" id="experience" type="number" value="{{ $doctor->experience_years ?? '' }}" disabled/>
</div>
</div>
<div>
<label class="block text-sm text-hb-text-secondary mb-1 font-semibold" for="certification">Bằng cấp/Chứng chỉ</label>
<input class="w-full border-gray-300 rounded-md shadow-sm focus:ring-hb-blue focus:border-hb-blue" id="certification" type="text" value="{{ $doctor->certification ?? '' }}" disabled/>
</div>
<div>
<label class="block text-sm text-hb-text-secondary mb-1 font-semibold" for="workplace">Phòng khám</label>
<input class="w-full border-gray-300 rounded-md shadow-sm focus:ring-hb-blue focus:border-hb-blue" id="workplace" type="text" value="{{ $doctor->clinic->name ?? 'Chưa cập nhật' }}" disabled/>
</div>
<div>
<label class="block text-sm text-hb-text-secondary mb-1 font-semibold" for="bio">Giới thiệu bản thân</label>
<textarea class="w-full border-gray-300 rounded-md shadow-sm focus:ring-hb-blue focus:border-hb-blue resize-y" id="bio" rows="5" disabled>{{ $doctor->bio ?? '' }}</textarea>
</div>
</section>
</div>
<!-- END: LeftColumn -->
<!-- BEGIN: RightColumn -->
<div class="lg:col-span-1 space-y-6">
<!-- Card: Patient Reviews -->
<section class="bg-white rounded-xl p-8 shadow" data-purpose="patient-reviews-card">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-bold">Đánh giá từ bệnh nhân</h3>
    </div>
    
    <div class="space-y-4">
        @if($feedbacks->count() > 0)
            @foreach($feedbacks as $feedback)
            <div class="flex items-center space-x-3">
                <img alt="Avatar bệnh nhân" 
                     class="w-10 h-10 rounded-full object-cover" 
                     src="{{ $feedback->patient?->user?->avatar_url ?? asset('images/default-avatar.jpg') }}"
                     onerror="this.onerror=null;this.src='{{ asset('images/default-avatar.jpg') }}'"/>
                <div class="flex-grow">
                    <p class="font-semibold text-sm">
                        {{ $feedback->patient->user->name ?? $feedback->patient->name ?? 'Khách hàng' }}
                    </p>
                    <p class="text-xs text-gray-500">
                        {{ \Carbon\Carbon::parse($feedback->dateBooking)->format('d/m/Y') }} 
                        {{ $feedback->timeBooking }}
                    </p>
                    <div class="flex items-center text-yellow-400 my-1">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star text-xs {{ $i <= $feedback->rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                        @endfor
                        <span class="ml-2 text-xs text-gray-600">{{ $feedback->rating }}/5</span>
                    </div>
                    @if($feedback->content)
                        <p class="text-sm text-gray-700 mt-1">{{ $feedback->content }}</p>
                    @endif
                </div>
            </div>
            @endforeach
        @else
            <p class="text-gray-500 text-center py-4">Chưa có đánh giá nào</p>
        @endif
    </div>
</section>
</div>
<!-- END: RightColumn -->
</div>
</form>
</main>
<!-- END: MainContent -->
</div>
</body></html>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const btn = document.getElementById("doctorMenuBtn");
        const dropdown = document.getElementById("doctorDropdown");

        const editBtn = document.getElementById("editBtn");
        const saveBtn = document.getElementById("saveBtn");
        const cancelBtn = document.getElementById("cancelBtn");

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

        const mobileBtn = document.getElementById("doctorMobileMenuBtn");
        const mobileMenu = document.getElementById("doctorMobileMenu");
        const mobileIcon = document.getElementById("doctorMobileMenuIcon");
        if (mobileBtn && mobileMenu) {
            mobileBtn.addEventListener("click", function (e) {
                e.stopPropagation();
                const isHidden = mobileMenu.classList.toggle("hidden");
                if (mobileIcon) mobileIcon.textContent = isHidden ? "menu" : "close";
            });
            document.addEventListener("click", function (event) {
                if (!mobileMenu.classList.contains("hidden") && !mobileBtn.contains(event.target) && !mobileMenu.contains(event.target)) {
                    mobileMenu.classList.add("hidden");
                    if (mobileIcon) mobileIcon.textContent = "menu";
                }
            });
        }

        // Chỉ cho phép chỉnh sửa các trường cá nhân (chứa name attribute và nằm trong personal-information-card)
        const personalSection = document.querySelector('[data-purpose="personal-information-card"]');
        const personalFields = personalSection ? personalSection.querySelectorAll("input[name], select[name], textarea[name]") : [];

        // Bật chế độ chỉnh sửa
        editBtn.addEventListener("click", function () {
            personalFields.forEach(f => {
                f.disabled = false;
                f.classList.add("ring-2", "ring-offset-2", "ring-blue-500");
            });

            editBtn.classList.add("hidden");
            saveBtn.classList.remove("hidden");
            cancelBtn.classList.remove("hidden");
            personalSection.classList.add("ring-2", "ring-blue-300");
        });

        // Hủy chỉnh sửa → Khóa lại
        cancelBtn.addEventListener("click", function () {
            personalFields.forEach(f => {
                f.disabled = true;
                f.classList.remove("ring-2", "ring-offset-2", "ring-blue-500");
            });

            editBtn.classList.remove("hidden");
            saveBtn.classList.add("hidden");
            cancelBtn.classList.add("hidden");
            personalSection.classList.remove("ring-2", "ring-blue-300");
        });

        // Lưu thay đổi
        saveBtn.addEventListener("click", function () {
            document.getElementById("doctorProfileForm").submit();
        });

        // Avatar upload
        const avatarEditBtn = document.getElementById("avatarEditBtn");
        const avatarInput = document.getElementById("avatarInput");
        const avatarPreview = document.getElementById("avatarPreview");

        avatarEditBtn.addEventListener("click", function (e) {
            e.preventDefault();
            avatarInput.click();
        });

        avatarInput.addEventListener("change", function (e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (event) {
                    avatarPreview.src = event.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    });
</script>