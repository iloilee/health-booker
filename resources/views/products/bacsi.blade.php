@extends('layouts.app')
@section('content')
<div class="relative flex h-auto min-h-screen w-full flex-col group/design-root overflow-x-hidden">
  <div class="layout-container flex h-full grow flex-col">
    <div class="px-4 sm:px-6 md:px-10 lg:px-16 flex flex-1 justify-center py-4 sm:py-6">
      <div class="layout-content-container flex flex-col max-w-7xl w-full flex-1">
        <main class="w-full py-4 sm:py-8">
          <form id="filterForm" method="GET" action="{{ route('doctors.index') }}">
            <div class="flex flex-col gap-6 lg:gap-8 md:flex-row">
              <aside class="w-full md:w-1/3 lg:w-1/4 xl:w-1/5">
                <div class="md:sticky md:top-20 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 sm:p-5">
                  <h2 class="text-lg font-bold text-slate-900 dark:text-slate-50 mb-4">
                    Bộ lọc tìm kiếm
                  </h2>
                  <div class="space-y-4 sm:space-y-5">
                    <div>
                      <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2" for="specialty">
                        Chuyên khoa
                      </label>
                      <select class="w-full rounded-md border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-50 focus:border-primary focus:ring-primary" 
                              id="specialty" name="specialty">
                        <option value="">Tất cả</option>
                        @foreach($specializations as $specialty)
                          <option value="{{ $specialty->name }}" {{ request('specialty') == $specialty->name ? 'selected' : '' }}>
                            {{ $specialty->name }}
                          </option>
                        @endforeach
                      </select>
                    </div>
                    <div>
                      <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2" for="experience">
                        Kinh nghiệm
                      </label>
                      <select class="w-full rounded-md border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-50 focus:border-primary focus:ring-primary" 
                              id="experience" name="experience">
                        <option value="">Tất cả</option>
                        <option value="Dưới 5 năm" {{ request('experience') == 'Dưới 5 năm' ? 'selected' : '' }}>Dưới 5 năm</option>
                        <option value="5 - 10 năm" {{ request('experience') == '5 - 10 năm' ? 'selected' : '' }}>5 - 10 năm</option>
                        <option value="10 - 15 năm" {{ request('experience') == '10 - 15 năm' ? 'selected' : '' }}>10 - 15 năm</option>
                        <option value="Trên 15 năm" {{ request('experience') == 'Trên 15 năm' ? 'selected' : '' }}>Trên 15 năm</option>
                      </select>
                    </div>
                    <div>
                      <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2" for="gender">
                        Giới tính
                      </label>
                      <select class="w-full rounded-md border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-50 focus:border-primary focus:ring-primary" 
                              id="gender" name="gender">
                        <option value="">Tất cả</option>
                        <option value="Nam" {{ request('gender') == 'Nam' ? 'selected' : '' }}>Nam</option>
                        <option value="Nữ" {{ request('gender') == 'Nữ' ? 'selected' : '' }}>Nữ</option>
                        <option value="Khác" {{ request('gender') == 'Khác' ? 'selected' : '' }}>Khác</option>
                      </select>
                    </div>
                    <button type="submit" class="w-full flex cursor-pointer items-center justify-center overflow-hidden rounded-lg h-11 px-4 bg-primary text-slate-50 text-sm font-bold leading-normal tracking-[0.015em] hover:bg-primary/90 transition-colors">
                      <span class="truncate">Áp dụng</span>
                    </button>
                    @if(request()->has('specialty') || request()->has('experience') || request()->has('gender'))
                      <a href="{{ route('doctors.index') }}" class="w-full flex cursor-pointer items-center justify-center overflow-hidden rounded-lg h-11 px-4 border border-slate-300 dark:border-slate-600 bg-transparent text-slate-700 dark:text-slate-200 text-sm font-bold hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
                        <span class="truncate">Xóa bộ lọc</span>
                      </a>
                    @endif
                  </div>
                </div>
              </aside>
              <div class="w-full md:w-2/3 lg:w-3/4 xl:w-4/5 min-w-0">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2 mb-6">
                  <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-50">
                    Danh sách Bác sĩ
                  </h1>
                  <p class="text-sm text-slate-600 dark:text-slate-400">
                    Tìm thấy {{ $doctors->total() }} kết quả
                  </p>
                </div>
                @if($doctors->count() > 0)
                  <div class="grid grid-cols-1 xl:grid-cols-2 gap-4 sm:gap-6">
                    @foreach($doctors as $doctor)
                      <div class="flex flex-col gap-4 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 sm:p-6 transition-shadow hover:shadow-lg">
                        <div class="flex flex-col sm:flex-row items-center sm:items-start text-center sm:text-left gap-4">
                          <img alt="Portrait of Dr. {{ $doctor->name }}" 
                               class="w-20 h-20 sm:w-24 sm:h-24 rounded-full object-cover shrink-0" 
                               src="{{ $doctor->avatar_url }}"
                               onerror="this.onerror=null;this.src='{{ asset('images/default-avatar.jpg') }}'">
                          <div class="flex-1 min-w-0">
                            <h3 class="text-lg font-bold text-slate-900 dark:text-slate-50 break-words">
                              BS. {{ $doctor->name }}
                            </h3>
                            <p class="text-sm text-primary font-medium">
                              {{ $doctor->doctorInfo->specialization->name ?? 'Chưa cập nhật' }}
                            </p>
                            @php
                              $docAvg = round((float) ($doctor->doctorInfo->feedbacks_avg_rating ?? 0), 1);
                              $docCount = (int) ($doctor->doctorInfo->feedbacks_count ?? 0);
                              $docFull = (int) floor($docAvg);
                              $docHalf = ($docAvg - $docFull) >= 0.5;
                            @endphp
                            <div class="flex items-center justify-center sm:justify-start gap-0.5 mt-1 text-yellow-500">
                              @for($i = 1; $i <= 5; $i++)
                                @if($docCount > 0 && $i <= $docFull)
                                  <span class="material-symbols-outlined !text-base" style="font-variation-settings: 'FILL' 1;">star</span>
                                @elseif($docCount > 0 && $docHalf && $i == $docFull + 1)
                                  <span class="material-symbols-outlined !text-base" style="font-variation-settings: 'FILL' 1;">star_half</span>
                                @else
                                  <span class="material-symbols-outlined !text-base text-slate-300 dark:text-slate-600">star</span>
                                @endif
                              @endfor
                              <span class="text-sm text-slate-500 dark:text-slate-400 ml-1">
                                {{ $docCount > 0 ? number_format($docAvg, 1) . " ({$docCount} đánh giá)" : 'Chưa có đánh giá' }}
                              </span>
                            </div>
                            <p class="text-sm text-slate-600 dark:text-slate-400 mt-2">
                              Kinh nghiệm: {{ $doctor->doctorInfo->experience_years ?? 'Chưa cập nhật' }} năm
                            </p>
                            <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
                              Giới tính: {{ $doctor->gender }}
                            </p>
                          </div>
                        </div>
                        <div class="flex flex-col sm:flex-row gap-3 mt-auto pt-4 border-t border-slate-200 dark:border-slate-700">
                          <a href="{{ route('doctors.show', $doctor->id) }}" 
                             class="w-full flex items-center justify-center rounded-lg h-11 px-4 border border-slate-300 dark:border-slate-600 bg-transparent text-slate-700 dark:text-slate-200 text-sm font-bold hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
                            Xem chi tiết
                          </a>
                          <!-- Cập nhật: Thay thế button bằng link -->
                          <a href="{{ route('booking.index', ['doctor' => $doctor->doctorInfo->id]) }}" 
                             class="w-full flex items-center justify-center rounded-lg h-11 px-4 bg-primary text-slate-50 text-sm font-bold hover:bg-primary/90 transition-colors">
                            Đặt lịch khám
                          </a>
                        </div>
                      </div>
                    @endforeach
                  </div>
                  
                  <!-- Pagination -->
                  <nav aria-label="Pagination" class="flex items-center justify-center mt-10">
                    {{ $doctors->withQueryString()->links('pagination::tailwind') }}
                  </nav>
                @else
                  <div class="text-center py-10">
                    <p class="text-slate-600 dark:text-slate-400">Không tìm thấy bác sĩ nào phù hợp với tiêu chí tìm kiếm.</p>
                  </div>
                @endif
              </div>
            </div>
          </form>
        </main>
      </div>
    </div>
  </div>
</div>
@endsection