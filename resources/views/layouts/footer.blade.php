<footer class="mt-10 border-t border-slate-200 dark:border-slate-700 bg-white/50 dark:bg-slate-900/50">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-10 pb-[max(1.5rem,env(safe-area-inset-bottom))]">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="col-span-1 md:col-span-2">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3 mb-4 text-slate-900 dark:text-slate-50">
                    <div class="size-7 text-primary shrink-0">
                        <svg fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <g clip-path="url(#clip0_6_330_footer)">
                                <path clip-rule="evenodd" d="M24 0.757355L47.2426 24L24 47.2426L0.757355 24L24 0.757355ZM21 35.7574V12.2426L9.24264 24L21 35.7574Z" fill="currentColor" fill-rule="evenodd"></path>
                            </g>
                            <defs>
                                <clipPath id="clip0_6_330_footer">
                                    <rect fill="white" height="48" width="48"></rect>
                                </clipPath>
                            </defs>
                        </svg>
                    </div>
                    <h2 class="text-slate-900 dark:text-slate-50 text-lg font-bold">
                        HealthBooker
                    </h2>
                </a>
                <p class="text-slate-600 dark:text-slate-400 text-sm max-w-md leading-relaxed">
                    Nền tảng đặt lịch khám bệnh trực tuyến, kết nối bạn với hàng
                    ngàn bác sĩ chuyên khoa hàng đầu.
                </p>
            </div>

            <div class="col-span-1">
                <h3 class="font-bold text-slate-900 dark:text-slate-50 mb-4">
                    Liên kết nhanh
                </h3>
                <ul class="space-y-2.5">
                    <li>
                        <a class="text-slate-600 dark:text-slate-400 hover:text-primary dark:hover:text-primary text-sm inline-block py-0.5" href="{{ route('gioithieu') }}">Về chúng tôi</a>
                    </li>
                    <li>
                        <a class="text-slate-600 dark:text-slate-400 hover:text-primary dark:hover:text-primary text-sm inline-block py-0.5" href="{{ route('cauhoithuonggap') }}">Câu hỏi thường gặp</a>
                    </li>
                    <li>
                        <a class="text-slate-600 dark:text-slate-400 hover:text-primary dark:hover:text-primary text-sm inline-block py-0.5" href="{{ route('dieukhoansudung') }}">Điều khoản sử dụng</a>
                    </li>
                    <li>
                        <a class="text-slate-600 dark:text-slate-400 hover:text-primary dark:hover:text-primary text-sm inline-block py-0.5" href="{{ route('chinhsachbaomat') }}">Chính sách bảo mật</a>
                    </li>
                </ul>
            </div>

            <div class="col-span-1">
                <h3 class="font-bold text-slate-900 dark:text-slate-50 mb-4">
                    Liên hệ
                </h3>
                <ul class="space-y-2.5 text-sm text-slate-600 dark:text-slate-400">
                    <li class="flex items-start gap-2">
                        <span class="material-symbols-outlined !text-base shrink-0 mt-0.5">location_on</span>
                        <a href="https://maps.google.com/?q=Phường+8,+Thành+phố+Vĩnh+Long" target="_blank" rel="noopener" class="hover:text-primary break-words">
                            123 Đường ABC, Phường 8, Thành phố Vĩnh Long
                        </a>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="material-symbols-outlined !text-base shrink-0">mail</span>
                        <a href="mailto:contact@healthbooker.com" class="hover:text-primary break-all">contact@healthbooker.com</a>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="material-symbols-outlined !text-base shrink-0">call</span>
                        <a href="tel:02838123456" class="hover:text-primary">028 3812 3456</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="mt-8 pt-6 border-t border-slate-200 dark:border-slate-700 text-center text-sm text-slate-500 dark:text-slate-400">
            <p>© 2025 <strong class="font-bold">HealthBooker</strong> - Developed by <strong class="font-bold">iloilee</strong></p>
        </div>
    </div>
</footer>
