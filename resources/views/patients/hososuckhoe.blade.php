<!DOCTYPE html>
<html class="dark" lang="vi">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0, viewport-fit=cover" name="viewport" />
    <meta name="theme-color" content="#101922" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}" />
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}" />
    <title>HealthBooker | Hồ Sơ Sức Khỏe</title>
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
              success: "#22c55e",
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
<div class="relative flex h-auto min-h-screen w-full flex-col group/design-root overflow-x-hidden">
    <header
        class="sticky top-0 z-40 bg-card-light dark:bg-card-dark bg-white dark:bg-slate-900 shadow-sm border-b border-slate-200 dark:border-slate-800">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-4">
            <div class="flex items-center gap-8">
                <a class="flex items-center gap-2.5 text-primary dark:text-white shrink-0" href="{{ route('home') }}">
                    <div class="size-7 text-primary shrink-0">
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
                    <span class="text-lg sm:text-xl font-bold text-[#0d141b] dark:text-gray-100">HealthBooker</span>
                </a>
                <nav class="hidden lg:flex items-center gap-7">
                    <a
                        class="{{ request()->routeIs('home')
                            ? 'text-primary text-sm font-bold leading-normal'
                            : 'text-slate-700 dark:text-slate-300 hover:text-primary dark:hover:text-primary font-medium' }} text-sm leading-normal"
                        href="{{ route('home') }}"
                    >
                        Trang chủ
                    </a>
                    <a
                        class="{{ request()->routeIs('benhnhanlog')
                            ? 'text-primary text-sm font-bold leading-normal'
                            : 'text-slate-700 dark:text-slate-300 hover:text-primary dark:hover:text-primary font-medium' }} text-sm leading-normal"
                        href="{{ route('benhnhanlog') }}"
                    >
                        Tổng quan
                    </a>
                    @php
                        $showAppointmentBtn = Auth::check() && Auth::user()->roleId == 3;
                    @endphp
                    @if($showAppointmentBtn)
                        <a
                            class="{{ request()->routeIs('hososuckhoe')
                                ? 'text-primary text-sm font-bold leading-normal'
                                : 'text-slate-700 dark:text-slate-300 hover:text-primary dark:hover:text-primary font-medium' }} text-sm leading-normal"
                            href="{{ route('hososuckhoe') }}"
                        >
                            Hồ sơ sức khỏe
                        </a>
                        <a
                            class="{{ request()->routeIs('booking.index')
                                ? 'text-primary text-sm font-bold leading-normal'
                                : 'text-slate-700 dark:text-slate-300 hover:text-primary dark:hover:text-primary font-medium' }} text-sm leading-normal"
                            href="{{ route('booking.index') }}"
                        >
                            Đặt lịch khám
                        </a>
                    @endif
                </nav>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                @include('partials.theme-toggle')
                @include('partials.lang-toggle')
                <button
                    class="flex items-center justify-center size-10 rounded-full text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800"
                >
                    <span class="material-symbols-outlined">notifications</span>
                </button>
                <div class="relative hidden lg:block">
                    <div id="doctorMenuBtn" class="flex items-center gap-3 cursor-pointer">
                        <img src="{{ $user->avatar_url }}"
                            onerror="this.onerror=null;this.src='{{ asset('images/default-avatar.jpg') }}'"
                            alt="Avatar"
                            class="w-10 h-10 rounded-full object-cover">
                        <div class="text-sm">
                            <p class="font-bold text-slate-900 dark:text-slate-50">{{ $user->name ?? 'Người dùng' }}</p>
                            <p class="text-slate-500 dark:text-slate-400">
                            @if($user->roleId == 1)
                                Quản trị viên
                            @elseif($user->roleId == 2)
                                Bác sĩ
                            @elseif($user->roleId == 3)
                                Bệnh nhân
                            @else
                                Người dùng
                            @endif
                            </p>
                        </div>

                        <span class="material-symbols-outlined text-slate-600 dark:text-slate-400">
                            expand_more
                        </span>
                    </div>
                    <div
                        id="doctorDropdown"
                        class="absolute right-0 mt-2 w-44 bg-white dark:bg-slate-800 shadow-lg rounded-lg border border-slate-200 dark:border-slate-700 hidden z-50"
                    >
                        <a
                            href="{{ route('hososuckhoe') }}"
                            class="block px-4 py-2 text-sm hover:bg-slate-100 dark:hover:bg-slate-700"
                        >
                            Hồ sơ sức khỏe
                        </a>
                        <a
                            href="{{ route('password.change') }}"
                            class="block px-4 py-2 text-sm hover:bg-slate-100 dark:hover:bg-slate-700"
                        >
                            Đổi mật khẩu
                        </a>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button
                                type="submit"
                                class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30"
                            >
                                Đăng xuất
                            </button>
                        </form>
                    </div>
                </div>
                <button type="button" id="patientMobileMenuBtn" aria-label="Mở menu" class="lg:hidden flex items-center justify-center size-11 rounded-lg text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">
                    <span class="material-symbols-outlined" id="patientMobileMenuIcon">menu</span>
                </button>
            </div>
        </div>
        </div>
        <div id="patientMobileMenu" class="lg:hidden hidden border-t border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-3 space-y-1 shadow-lg">
            <div class="flex items-center gap-3 px-2 py-2 border-b border-slate-100 dark:border-slate-800 mb-2">
                <img src="{{ $user->avatar_url }}" onerror="this.onerror=null;this.src='{{ asset('images/default-avatar.jpg') }}'" alt="Avatar" class="w-10 h-10 rounded-full object-cover">
                <div class="min-w-0">
                    <p class="text-sm font-bold text-slate-900 dark:text-slate-50 truncate">{{ $user->name ?? 'Người dùng' }}</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Bệnh nhân</p>
                </div>
            </div>
            <a href="{{ route('home') }}" class="flex items-center min-h-[44px] px-3 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">Trang chủ</a>
            <a href="{{ route('benhnhanlog') }}" class="flex items-center min-h-[44px] px-3 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">Tổng quan</a>
            <a href="{{ route('hososuckhoe') }}" class="flex items-center min-h-[44px] px-3 rounded-lg text-sm font-bold bg-primary/10 text-primary">Hồ sơ sức khỏe</a>
            <a href="{{ route('booking.index') }}" class="flex items-center min-h-[44px] px-3 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">Đặt lịch khám</a>
            <a href="{{ route('password.change') }}" class="flex items-center min-h-[44px] px-3 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">Đổi mật khẩu</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center min-h-[44px] px-3 rounded-lg text-left text-sm font-semibold text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30">Đăng xuất</button>
            </form>
        </div>
    </header>

    <div class="layout-container flex h-full grow flex-col">
    <div class="flex flex-1 justify-center">
        <div class="layout-content-container flex flex-col max-w-[1280px] flex-1">
            <main class="flex flex-col gap-8 px-4 md:px-10 py-8">
                @if(session('success'))
                    <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700 dark:border-green-800 dark:bg-green-900/20 dark:text-green-400">
                        {{ session('success') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-800 dark:bg-red-900/20 dark:text-red-400">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                {{-- <!-- Thông tin bệnh nhân -->
                <div class="flex flex-col md:flex-row gap-6 items-start md:items-center justify-between bg-white dark:bg-slate-800 p-6 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700">
                    <div class="flex items-center gap-6">
                        <div class="w-24 h-24 rounded-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center overflow-hidden border-2 border-primary/20">
                            <img alt="Patient" class="w-full h-full object-cover" src="{{ $user->avatar_url }}" onerror="this.onerror=null;this.src='{{ asset('images/default-avatar.jpg') }}'">
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">
                                {{ $patient->name ?? 'Chưa có tên' }}
                            </h1>
                            <p class="text-slate-500 dark:text-slate-400 text-sm">
                                Mã bệnh nhân:
                                <span class="font-mono text-slate-700 dark:text-slate-300">
                                    {{ $patientCode }}
                                </span>
                            </p>
                            <div class="flex flex-wrap gap-4 mt-3">
                                <span class="inline-flex items-center gap-1 text-sm text-slate-600 dark:text-slate-300 bg-slate-100 dark:bg-slate-700 px-3 py-1 rounded-full">
                                    <span class="material-symbols-outlined text-base">calendar_month</span>

                                    @if ($patient->date_of_birth)
                                        {{ \Carbon\Carbon::parse($patient->date_of_birth)->format('d/m/Y') }}
                                        ({{ \Carbon\Carbon::parse($patient->date_of_birth)->age }} tuổi)
                                    @else
                                        Chưa cập nhật
                                    @endif
                                </span>

                                @if($patient->phone)
                                <span class="inline-flex items-center gap-1 text-sm text-slate-600 dark:text-slate-300 bg-slate-100 dark:bg-slate-700 px-3 py-1 rounded-full">
                                    <span class="material-symbols-outlined text-base">call</span>
                                    {{ $patient->phone }}
                                </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="flex gap-3 w-full md:w-auto">
                        <a href="{{ route('booking.index') }}">
                            <button class="flex-1 md:flex-none items-center justify-center gap-2 bg-primary text-white px-5 py-2.5 rounded-lg font-medium hover:bg-primary/90 transition-colors flex">
                                <span class="material-symbols-outlined text-lg">edit_calendar</span>
                                Đặt lịch khám mới
                            </button>
                        </a>
                    </div>
                </div>

                <!-- Thông tin sức khỏe -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <!-- Nhóm máu -->
                    <div class="bg-white dark:bg-slate-800 p-5 rounded-xl border border-slate-100 dark:border-slate-700 shadow-sm">
                        <div class="flex items-center gap-2 text-slate-500 dark:text-slate-400 mb-2">
                            <span class="material-symbols-outlined text-red-500">favorite</span>
                            <span class="text-sm font-medium">Nhóm máu</span>
                        </div>
                        <p class="text-2xl font-bold text-slate-900 dark:text-white">
                            {{ $patient->extraInfo?->blood_type ?? 'Chưa cập nhật' }}
                        </p>
                    </div>

                    <!-- Chiều cao -->
                    <div class="bg-white dark:bg-slate-800 p-5 rounded-xl border border-slate-100 dark:border-slate-700 shadow-sm">
                        <div class="flex items-center gap-2 text-slate-500 dark:text-slate-400 mb-2">
                            <span class="material-symbols-outlined text-blue-500">height</span>
                            <span class="text-sm font-medium">Chiều cao</span>
                        </div>
                        <p class="text-2xl font-bold text-slate-900 dark:text-white">
                            {{ $patient->extraInfo?->height ?? '--' }}
                            <span class="text-base font-normal text-slate-500">cm</span>
                        </p>
                    </div>

                    <!-- Cân nặng -->
                    <div class="bg-white dark:bg-slate-800 p-5 rounded-xl border border-slate-100 dark:border-slate-700 shadow-sm">
                        <div class="flex items-center gap-2 text-slate-500 dark:text-slate-400 mb-2">
                            <span class="material-symbols-outlined text-green-500">monitor_weight</span>
                            <span class="text-sm font-medium">Cân nặng</span>
                        </div>
                        <p class="text-2xl font-bold text-slate-900 dark:text-white">
                            {{ $patient->extraInfo?->weight ?? '--' }}
                            <span class="text-base font-normal text-slate-500">kg</span>
                        </p>
                    </div>

                    <!-- BMI -->
                    <div class="bg-white dark:bg-slate-800 p-5 rounded-xl border border-slate-100 dark:border-slate-700 shadow-sm">
                        <div class="flex items-center gap-2 text-slate-500 dark:text-slate-400 mb-2">
                            <span class="material-symbols-outlined text-orange-500">accessibility_new</span>
                            <span class="text-sm font-medium">BMI</span>
                        </div>
                        <p class="text-2xl font-bold text-slate-900 dark:text-white">
                            {{ $patient->extraInfo?->bmi ?? '--' }}
                            @if($patient->extraInfo?->bmi)
                            <span class="text-base font-normal text-slate-500">
                                ({{ $patient->extraInfo?->bmi_status }})
                            </span>
                            @endif
                        </p>
                    </div>
                </div>

                <!-- Lịch sử khám bệnh -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-2 space-y-8">
                        <section class="bg-white dark:bg-slate-800 rounded-xl border border-slate-100 dark:border-slate-700 shadow-sm overflow-hidden">
                            <div class="p-6 border-b border-slate-100 dark:border-slate-700 flex justify-between items-center">
                                <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                                    <span class="material-symbols-outlined text-primary">history</span>
                                    Lịch sử đặt lịch
                                </h3>
                            </div>
                            <div class="divide-y divide-slate-100 dark:divide-slate-700">
                                @if($patient->dateBooking)
                                <div class="p-6 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                                    <div class="flex justify-between items-start mb-2">
                                        <div>
                                            <h4 class="font-bold text-slate-900 dark:text-white">
                                                Đặt lịch khám
                                            </h4>
                                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                                {{ $patient->description ?? 'Không có mô tả' }}
                                            </p>
                                        </div>
                                        <span class="text-sm font-medium text-slate-500 bg-slate-100 dark:bg-slate-700 dark:text-slate-300 px-2 py-1 rounded">
                                            {{ $patient->dateBooking->format('d/m/Y') }}
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-2 mt-2">
                                        <span class="text-sm text-slate-600 dark:text-slate-300">
                                            <span class="material-symbols-outlined align-middle text-base">schedule</span>
                                            {{ $patient->timeBooking ?? '--:--' }}
                                        </span>
                                        @if($patient->doctor)
                                        <span class="text-sm text-slate-600 dark:text-slate-300">
                                            <span class="material-symbols-outlined align-middle text-base">person</span>
                                            {{ $patient->doctor->user->name ?? 'Bác sĩ' }}
                                        </span>
                                        @endif
                                    </div>
                                    @if($patient->status)
                                    <div class="mt-3">
                                        <span class="inline-flex items-center gap-1 text-xs px-2 py-1 rounded 
                                            @if($patient->status->name == 'Chờ xác nhận') bg-yellow-100 text-yellow-800 border border-yellow-200
                                            @elseif($patient->status->name == 'Đã xác nhận') bg-green-100 text-green-800 border border-green-200
                                            @elseif($patient->status->name == 'Đã khám') bg-blue-100 text-blue-800 border border-blue-200
                                            @else bg-red-100 text-red-800 border border-red-200 @endif">
                                            {{ $patient->status->name }}
                                        </span>
                                    </div>
                                    @endif
                                </div>
                                @else
                                <div class="p-6 text-center text-slate-500">
                                    Chưa có lịch sử đặt lịch
                                </div>
                                @endif
                            </div>
                        </section>
                    </div>

                    <!-- Phần sidebar -->
                    <div class="lg:col-span-1 space-y-8">
                        <!-- Thông tin bổ sung -->
                        @if($patient->extraInfo?->moreInfo || $patient->extraInfo?->historyBreath)
                        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-100 dark:border-slate-700 shadow-sm p-6">
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                                <span class="material-symbols-outlined text-blue-500">info</span>
                                Thông tin bổ sung
                            </h3>
                            @if($patient->extraInfo?->moreInfo)
                            <div class="mb-4">
                                <h4 class="text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">
                                    Thông tin thêm
                                </h4>
                                <p class="text-sm text-slate-600 dark:text-slate-400">
                                    {{ $patient->extraInfo->moreInfo }}
                                </p>
                            </div>
                            @endif
                            @if($patient->extraInfo?->historyBreath)
                            <div>
                                <h4 class="text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">
                                    Tiền sử hô hấp
                                </h4>
                                <p class="text-sm text-slate-600 dark:text-slate-400">
                                    {{ $patient->extraInfo->historyBreath }}
                                </p>
                            </div>
                            @endif
                        </div>
                        @endif
                    </div>
                </div> --}}

                <!-- Thông tin bệnh nhân -->
                <div class="flex flex-col md:flex-row gap-6 items-start md:items-center justify-between bg-white dark:bg-slate-800 p-6 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700">
                    <div class="flex items-center gap-6">
                        <div class="w-24 h-24 rounded-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center overflow-hidden border-2 border-primary/20">
                            <img alt="Patient" class="w-full h-full object-cover" src="{{ $user->avatar_url }}" onerror="this.onerror=null;this.src='{{ asset('images/default-avatar.jpg') }}'">
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">
                                {{ $user->name ?? 'Chưa có tên' }}
                            </h1>
                            <p class="text-slate-500 dark:text-slate-400 text-sm">
                                Mã bệnh nhân:
                                <span class="font-mono text-slate-700 dark:text-slate-300">
                                    {{ $patientCode }}
                                </span>
                            </p>
                            <div class="flex flex-wrap gap-4 mt-3">
                                @if($latestPatient)
                                    <span class="inline-flex items-center gap-1 text-sm text-slate-600 dark:text-slate-300 bg-slate-100 dark:bg-slate-700 px-3 py-1 rounded-full">
                                        <span class="material-symbols-outlined text-base">calendar_month</span>
                                        @if ($latestPatient->date_of_birth)
                                            {{ \Carbon\Carbon::parse($latestPatient->date_of_birth)->format('d/m/Y') }}
                                            ({{ \Carbon\Carbon::parse($latestPatient->date_of_birth)->age }} tuổi)
                                        @else
                                            Chưa cập nhật
                                        @endif
                                    </span>
                                    @if($latestPatient->gender)
                                    <span class="inline-flex items-center gap-1 text-sm text-slate-600 dark:text-slate-300 bg-slate-100 dark:bg-slate-700 px-3 py-1 rounded-full">
                                        <span class="material-symbols-outlined text-base">person</span>
                                        {{ $latestPatient->gender }}
                                    </span>
                                    @endif
                                    @if($latestPatient->phone)
                                    <span class="inline-flex items-center gap-1 text-sm text-slate-600 dark:text-slate-300 bg-slate-100 dark:bg-slate-700 px-3 py-1 rounded-full">
                                        <span class="material-symbols-outlined text-base">call</span>
                                        {{ $latestPatient->phone }}
                                    </span>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-3 w-full md:w-auto">
                        <button type="button" onclick="openHealthModal()" class="flex-1 md:flex-none items-center justify-center gap-2 border border-primary text-primary px-5 py-2.5 rounded-lg font-medium hover:bg-primary/10 transition-colors flex">
                            <span class="material-symbols-outlined text-lg">edit</span>
                            Cập nhật chỉ số sức khỏe
                        </button>
                        <a href="{{ route('booking.index') }}" class="flex-1 md:flex-none items-center justify-center gap-2 bg-primary text-white px-5 py-2.5 rounded-lg font-medium hover:bg-primary/90 transition-colors flex">
                            <span class="material-symbols-outlined text-lg">edit_calendar</span>
                            Đặt lịch khám mới
                        </a>
                    </div>
                </div>

                <!-- Thông tin sức khỏe -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <!-- Nhóm máu -->
                    <div class="bg-white dark:bg-slate-800 p-5 rounded-xl border border-slate-100 dark:border-slate-700 shadow-sm">
                        <div class="flex items-center gap-2 text-slate-500 dark:text-slate-400 mb-2">
                            <span class="material-symbols-outlined text-red-500">favorite</span>
                            <span class="text-sm font-medium">Nhóm máu</span>
                        </div>
                        <p class="text-2xl font-bold text-slate-900 dark:text-white">
                            {{ $user->extraInfo?->blood_type ?? 'Chưa cập nhật' }}
                        </p>
                    </div>

                    <!-- Chiều cao -->
                    <div class="bg-white dark:bg-slate-800 p-5 rounded-xl border border-slate-100 dark:border-slate-700 shadow-sm">
                        <div class="flex items-center gap-2 text-slate-500 dark:text-slate-400 mb-2">
                            <span class="material-symbols-outlined text-blue-500">height</span>
                            <span class="text-sm font-medium">Chiều cao</span>
                        </div>
                        <p class="text-2xl font-bold text-slate-900 dark:text-white">
                            {{ $user->extraInfo?->height ?? '--' }}
                            <span class="text-base font-normal text-slate-500">cm</span>
                        </p>
                    </div>

                    <!-- Cân nặng -->
                    <div class="bg-white dark:bg-slate-800 p-5 rounded-xl border border-slate-100 dark:border-slate-700 shadow-sm">
                        <div class="flex items-center gap-2 text-slate-500 dark:text-slate-400 mb-2">
                            <span class="material-symbols-outlined text-green-500">monitor_weight</span>
                            <span class="text-sm font-medium">Cân nặng</span>
                        </div>
                        <p class="text-2xl font-bold text-slate-900 dark:text-white">
                            {{ $user->extraInfo?->weight ?? '--' }}
                            <span class="text-base font-normal text-slate-500">kg</span>
                        </p>
                    </div>

                    <!-- BMI -->
                    <div class="bg-white dark:bg-slate-800 p-5 rounded-xl border border-slate-100 dark:border-slate-700 shadow-sm">
                        <div class="flex items-center gap-2 text-slate-500 dark:text-slate-400 mb-2">
                            <span class="material-symbols-outlined text-orange-500">accessibility_new</span>
                            <span class="text-sm font-medium">BMI</span>
                        </div>
                        <p class="text-2xl font-bold text-slate-900 dark:text-white">
                            {{ $user->extraInfo?->bmi ?? '--' }}
                            @if($user->extraInfo?->bmi)
                            <span class="text-base font-normal text-slate-500">
                                ({{ $user->extraInfo?->bmi_status }})
                            </span>
                            @endif
                        </p>
                    </div>
                </div>

                <!-- Lịch sử khám bệnh - HIỂN THỊ TẤT CẢ PATIENTS -->
                <section class="bg-white dark:bg-slate-800 rounded-xl border border-slate-100 dark:border-slate-700 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-slate-100 dark:border-slate-700 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">history</span>
                            Lịch sử đặt lịch ({{ $allPatients->count() }} lịch hẹn)
                        </h3>
                    </div>
                    <div class="divide-y divide-slate-100 dark:divide-slate-700">
                        @forelse($allPatients as $appointment)
                        <div class="p-6 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <h4 class="font-bold text-slate-900 dark:text-white">
                                        {{ $appointment->description ?? 'Khám bệnh' }}
                                    </h4>
                                    {{-- <p class="text-sm text-slate-500 dark:text-slate-400">
                                        {{ $appointment->name }} - {{ $appointment->phone }}
                                    </p> --}}
                                </div>
                                <span class="text-sm font-medium text-slate-500 bg-slate-100 dark:bg-slate-700 dark:text-slate-300 px-2 py-1 rounded">
                                    {{ $appointment->dateBooking->format('d/m/Y') }}
                                </span>
                            </div>
                            <div class="flex items-center gap-4 mt-2">
                                <span class="text-sm text-slate-600 dark:text-slate-300">
                                    <span class="material-symbols-outlined align-middle text-base">schedule</span>
                                    {{ $appointment->timeBooking ?? '--:--' }}
                                </span>
                                @if($appointment->doctor)
                                <span class="text-sm text-slate-600 dark:text-slate-300">
                                    <span class="material-symbols-outlined align-middle text-base">person</span>
                                    {{ $appointment->doctor->user->name ?? 'Bác sĩ' }}
                                </span>
                                @endif
                                @if($appointment->status)
                                <span class="inline-flex items-center gap-1 text-xs px-2 py-1 rounded 
                                    @if($appointment->status->name == 'Chờ xác nhận') bg-yellow-100 text-yellow-800 border border-yellow-200
                                    @elseif($appointment->status->name == 'Đã xác nhận') bg-green-100 text-green-800 border border-green-200
                                    @elseif($appointment->status->name == 'Đã khám') bg-blue-100 text-blue-800 border border-blue-200
                                    @else bg-red-100 text-red-800 border border-red-200 @endif">
                                    {{ $appointment->status->name }}
                                </span>
                                @endif
                                @if((int) $appointment->statusId === 3)
                                  @if($appointment->feedbacks->isEmpty())
                                  <button type="button" onclick="openFeedbackModal({{ $appointment->id }}, {{ \Illuminate\Support\Js::from($appointment->doctor->user->name ?? 'Bác sĩ') }})" class="text-xs font-semibold text-amber-600 dark:text-amber-400 hover:underline">
                                    Đánh giá bác sĩ
                                  </button>
                                  @else
                                  <span class="text-xs font-semibold text-amber-600 dark:text-amber-400">
                                    Đã đánh giá ({{ $appointment->feedbacks->first()->rating }} ★)
                                  </span>
                                  @endif
                                @endif
                            </div>
                        </div>
                        @empty
                        <div class="p-6 text-center text-slate-500">
                            Chưa có lịch sử đặt lịch
                        </div>
                        @endforelse
                    </div>
                </section>

                <!-- Thông tin bổ sung - LẤY TỪ USER EXTRAINFO -->
                @if($user->extraInfo && ($user->extraInfo->moreInfo || $user->extraInfo->historyBreath))
                <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-100 dark:border-slate-700 shadow-sm p-6">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-blue-500">info</span>
                        Thông tin bổ sung
                    </h3>
                    @if($user->extraInfo->moreInfo)
                    <div class="mb-4">
                        <h4 class="text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">
                            Thông tin thêm
                        </h4>
                        <p class="text-sm text-slate-600 dark:text-slate-400">
                            {{ $user->extraInfo->moreInfo }}
                        </p>
                    </div>
                    @endif
                    @if($user->extraInfo->historyBreath)
                    <div>
                        <h4 class="text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">
                            Tiền sử hô hấp
                        </h4>
                        <p class="text-sm text-slate-600 dark:text-slate-400">
                            {{ $user->extraInfo->historyBreath }}
                        </p>
                    </div>
                    @endif
                </div>
                @endif
            </main>
        </div>
    </div>
</div>

</div>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const btn = document.getElementById("doctorMenuBtn");
        const dropdown = document.getElementById("doctorDropdown");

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

        const mobileBtn = document.getElementById("patientMobileMenuBtn");
        const mobileMenu = document.getElementById("patientMobileMenu");
        const mobileIcon = document.getElementById("patientMobileMenuIcon");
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
        
    });

    function openHealthModal() {
        const modal = document.getElementById('healthProfileModal');
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    function closeHealthModal() {
        const modal = document.getElementById('healthProfileModal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }

    function openFeedbackModal(appointmentId, doctorName) {
        document.getElementById('feedbackAppointmentId').value = appointmentId;
        document.getElementById('feedbackDoctorName').textContent = 'BS. ' + doctorName;
        document.getElementById('feedbackContent').value = '';
        setFeedbackRating(5);
        const modal = document.getElementById('feedbackModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeFeedbackModal() {
        const modal = document.getElementById('feedbackModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function setFeedbackRating(rating) {
        document.getElementById('feedbackRating').value = rating;
        document.querySelectorAll('#feedbackStars button').forEach(btn => {
            const val = parseInt(btn.getAttribute('data-star'), 10);
            btn.classList.toggle('text-amber-400', val <= rating);
            btn.classList.toggle('text-slate-300', val > rating);
            btn.classList.toggle('dark:text-slate-600', val > rating);
        });
    }

    function submitFeedback(e) {
        e.preventDefault();
        const id = document.getElementById('feedbackAppointmentId').value;
        const rating = parseInt(document.getElementById('feedbackRating').value, 10);
        const content = document.getElementById('feedbackContent').value.trim();
        const btn = document.getElementById('feedbackSubmitBtn');
        btn.disabled = true;
        btn.textContent = 'Đang gửi...';

        fetch(`/patient/appointments/${id}/feedback`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
            },
            body: JSON.stringify({ rating, content })
        })
        .then(r => r.json())
        .then(data => {
            btn.disabled = false;
            btn.textContent = 'Gửi đánh giá';
            if (data.success) {
                alert(data.message || 'Cảm ơn bạn đã đánh giá!');
                location.reload();
            } else {
                alert(data.message || 'Không thể gửi đánh giá');
            }
        })
        .catch(() => {
            btn.disabled = false;
            btn.textContent = 'Gửi đánh giá';
            alert('Có lỗi xảy ra khi gửi đánh giá');
        });
    }
</script>

<!-- Modal Cập nhật Hồ sơ sức khỏe -->
<div id="healthProfileModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
  <div class="w-full max-w-lg rounded-xl bg-white dark:bg-slate-800 p-6 shadow-xl border border-slate-200 dark:border-slate-700 max-h-[90vh] overflow-y-auto">
    <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-700 pb-3 mb-4">
      <h3 class="text-lg font-bold text-slate-900 dark:text-white">Cập nhật chỉ số sức khỏe</h3>
      <button type="button" onclick="closeHealthModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
        <span class="material-symbols-outlined">close</span>
      </button>
    </div>
    <form method="POST" action="{{ route('hososuckhoe.update') }}" class="space-y-4">
      @csrf
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label for="blood_type" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Nhóm máu</label>
          <select id="blood_type" name="blood_type" class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 px-3 py-2 text-sm text-slate-900 dark:text-white">
            <option value="">-- Chọn --</option>
            @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bt)
              <option value="{{ $bt }}" {{ old('blood_type', $user->extraInfo?->blood_type) === $bt ? 'selected' : '' }}>{{ $bt }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label for="height" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Chiều cao (cm)</label>
          <input id="height" type="number" name="height" min="50" max="250" value="{{ old('height', $user->extraInfo?->height) }}" placeholder="VD: 170" class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 px-3 py-2 text-sm text-slate-900 dark:text-white" />
        </div>
        <div>
          <label for="weight" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Cân nặng (kg)</label>
          <input id="weight" type="number" name="weight" min="10" max="300" value="{{ old('weight', $user->extraInfo?->weight) }}" placeholder="VD: 65" class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 px-3 py-2 text-sm text-slate-900 dark:text-white" />
        </div>
      </div>
      <div>
        <label for="historyBreath" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Tiền sử bệnh / Hô hấp</label>
        <textarea id="historyBreath" name="historyBreath" rows="2" maxlength="1000" placeholder="VD: Viêm mũi dị ứng, hen suyễn..." class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 px-3 py-2 text-sm text-slate-900 dark:text-white">{{ old('historyBreath', $user->extraInfo?->historyBreath) }}</textarea>
      </div>
      <div>
        <label for="moreInfo" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Dị ứng thuốc &amp; Ghi chú thêm</label>
        <textarea id="moreInfo" name="moreInfo" rows="2" maxlength="1000" placeholder="VD: Dị ứng Penicillin, tiền sử gia đình..." class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 px-3 py-2 text-sm text-slate-900 dark:text-white">{{ old('moreInfo', $user->extraInfo?->moreInfo) }}</textarea>
      </div>
      <div class="flex justify-end gap-3 pt-2">
        <button type="button" onclick="closeHealthModal()" class="rounded-lg border border-slate-200 dark:border-slate-600 px-4 py-2 text-sm font-medium text-slate-700 dark:text-slate-300">Hủy</button>
        <button type="submit" class="rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white hover:bg-primary/90">Lưu chỉ số</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Đánh giá bác sĩ -->
<div id="feedbackModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
  <div class="w-full max-w-md rounded-xl bg-white dark:bg-slate-800 p-6 shadow-xl border border-slate-200 dark:border-slate-700">
    <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-700 pb-3 mb-4">
      <h3 class="text-lg font-bold text-slate-900 dark:text-white">Đánh giá bác sĩ</h3>
      <button type="button" onclick="closeFeedbackModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
        <span class="material-symbols-outlined">close</span>
      </button>
    </div>
    <p class="text-sm text-slate-600 dark:text-slate-300 mb-4">
      Bác sĩ: <strong id="feedbackDoctorName" class="text-slate-900 dark:text-white"></strong>
    </p>
    <form id="feedbackForm" onsubmit="submitFeedback(event)">
      <input type="hidden" id="feedbackAppointmentId" />
      <input type="hidden" id="feedbackRating" value="5" />
      <div class="mb-4">
        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Mức độ hài lòng *</label>
        <div class="flex items-center gap-2" id="feedbackStars">
          @for($s = 1; $s <= 5; $s++)
          <button type="button" onclick="setFeedbackRating({{ $s }})" data-star="{{ $s }}" class="text-3xl leading-none text-amber-400 transition-transform hover:scale-110">★</button>
          @endfor
        </div>
      </div>
      <div class="mb-5">
        <label for="feedbackContent" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Nhận xét của bạn</label>
        <textarea id="feedbackContent" rows="3" maxlength="1000" placeholder="Chia sẻ trải nghiệm khám bệnh..." class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 px-3 py-2 text-sm text-slate-900 dark:text-white"></textarea>
      </div>
      <div class="flex justify-end gap-3">
        <button type="button" onclick="closeFeedbackModal()" class="rounded-lg border border-slate-200 dark:border-slate-600 px-4 py-2 text-sm font-medium text-slate-700 dark:text-slate-300">Hủy</button>
        <button type="submit" id="feedbackSubmitBtn" class="rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white hover:bg-primary/90">Gửi đánh giá</button>
      </div>
    </form>
  </div>
</div>
</body>
</html>