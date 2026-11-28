@extends('layouts.app')
@section('content')
<div class="layout-container flex h-full grow flex-col">
        <main
          class="flex-1 w-full max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16"
        >
          <div
            class="bg-white dark:bg-background-dark p-6 sm:p-8 rounded-xl border border-slate-200 dark:border-slate-800 flex flex-col items-center text-center"
          >
            <div
              class="mb-4 flex size-16 items-center justify-center rounded-full bg-success/10 text-success"
            >
              <span
                class="material-symbols-outlined !text-4xl"
                style="font-variation-settings: 'FILL' 1"
                >check_circle</span
              >
            </div>
            <h1
              class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-slate-50 mb-2"
            >
              Đặt lịch khám thành công!
            </h1>
            <p class="text-slate-600 dark:text-slate-400 mb-8 max-w-md">
              Cảm ơn bạn đã tin tưởng HealthBooker. Thông tin chi tiết cuộc hẹn của bạn được hiển thị bên dưới.
            </p>
            @if(isset($appointment) && $appointment)
            @php
                $bookingDate = $appointment->dateBooking ? \Carbon\Carbon::parse($appointment->dateBooking) : null;
                $bookingTime = $appointment->timeBooking ? substr((string) $appointment->timeBooking, 0, 5) : '08:00';
                $doctorName = $appointment->doctor->user->name ?? 'Bác sĩ';
                $specializationName = $appointment->doctor->specialization->name ?? 'Chưa cập nhật';
                $clinicName = $appointment->doctor->clinic->name ?? 'Phòng khám HealthBooker';
                $clinicAddress = $appointment->doctor->clinic->address ?? '';
                $fullLocation = trim($clinicName . ($clinicAddress ? ' - ' . $clinicAddress : ''));
            @endphp
            <div
              class="w-full max-w-md bg-slate-50 dark:bg-slate-800/50 p-6 rounded-lg border border-slate-200 dark:border-slate-800 text-left space-y-4 mb-8"
            >
              <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-700 pb-3 mb-2">
                <h2 class="text-lg font-bold text-slate-900 dark:text-slate-50">
                  Tóm tắt lịch hẹn
                </h2>
                <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-primary/10 text-primary">
                  #{{ $appointment->id }}
                </span>
              </div>
              <div class="flex items-start gap-4">
                <span
                  class="material-symbols-outlined text-primary !text-xl mt-0.5"
                  >person</span
                >
                <div class="flex-1">
                  <p class="text-sm text-slate-500 dark:text-slate-400">
                    Bác sĩ
                  </p>
                  <p class="font-semibold text-slate-800 dark:text-slate-200">
                    BS. {{ $doctorName }}
                  </p>
                </div>
              </div>
              <div class="flex items-start gap-4">
                <span
                  class="material-symbols-outlined text-primary !text-xl mt-0.5"
                  >medical_services</span
                >
                <div class="flex-1">
                  <p class="text-sm text-slate-500 dark:text-slate-400">
                    Chuyên khoa
                  </p>
                  <p class="font-semibold text-slate-800 dark:text-slate-200">
                    {{ $specializationName }}
                  </p>
                </div>
              </div>
              <div class="flex items-start gap-4">
                <span
                  class="material-symbols-outlined text-primary !text-xl mt-0.5"
                  >calendar_month</span
                >
                <div class="flex-1">
                  <p class="text-sm text-slate-500 dark:text-slate-400">
                    Thời gian
                  </p>
                  <p class="font-semibold text-slate-800 dark:text-slate-200">
                    {{ $bookingTime }}@if($bookingDate) - {{ ucfirst($bookingDate->locale('vi')->isoFormat('dddd')) }}, {{ $bookingDate->format('d/m/Y') }}@endif
                  </p>
                </div>
              </div>
              <div class="flex items-start gap-4">
                <span
                  class="material-symbols-outlined text-primary !text-xl mt-0.5"
                  >location_on</span
                >
                <div class="flex-1">
                  <p class="text-sm text-slate-500 dark:text-slate-400">
                    Địa điểm
                  </p>
                  <p class="font-semibold text-slate-800 dark:text-slate-200">
                    {{ $fullLocation }}
                  </p>
                </div>
              </div>
            </div>
            <div class="flex flex-wrap justify-center gap-3 sm:gap-4 w-full">
              <button
                type="button"
                id="addToCalendarBtn"
                class="flex-1 sm:flex-none flex min-w-[160px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-11 px-4 bg-primary text-white text-sm font-bold leading-normal tracking-[0.015em] hover:bg-primary/90"
              >
                <span class="material-symbols-outlined !text-xl mr-2"
                  >event</span
                >
                <span class="truncate">Thêm vào lịch</span>
              </button>
              <a
                href="{{ route('home') }}"
                class="flex-1 sm:flex-none flex min-w-[160px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-11 px-4 bg-slate-100 dark:bg-slate-800 text-slate-900 dark:text-slate-50 text-sm font-bold leading-normal tracking-[0.015em] hover:bg-slate-200 dark:hover:bg-slate-700"
              >
                <span class="material-symbols-outlined !text-xl mr-2"
                  >home</span
                >
                <span class="truncate">Về trang chủ</span>
              </a>
            </div>
            @else
            <div class="w-full max-w-md bg-slate-50 dark:bg-slate-800/50 p-6 rounded-lg border border-slate-200 dark:border-slate-800 mb-8">
              <p class="text-slate-600 dark:text-slate-300 text-sm">Bạn chưa có lịch hẹn mới nào. Hãy đặt lịch để được bác sĩ tư vấn.</p>
            </div>
            <div class="flex flex-wrap justify-center gap-3 sm:gap-4 w-full">
              <a
                href="{{ route('booking.index') }}"
                class="flex-1 sm:flex-none flex min-w-[160px] max-w-[480px] items-center justify-center rounded-lg h-11 px-4 bg-primary text-white text-sm font-bold hover:bg-primary/90"
              >
                <span class="material-symbols-outlined !text-xl mr-2">calendar_add_on</span>
                <span class="truncate">Đặt lịch khám ngay</span>
              </a>
              <a
                href="{{ route('home') }}"
                class="flex-1 sm:flex-none flex min-w-[160px] max-w-[480px] items-center justify-center rounded-lg h-11 px-4 bg-slate-100 dark:bg-slate-800 text-slate-900 dark:text-slate-50 text-sm font-bold hover:bg-slate-200 dark:hover:bg-slate-700"
              >
                <span class="material-symbols-outlined !text-xl mr-2">home</span>
                <span class="truncate">Về trang chủ</span>
              </a>
            </div>
            @endif
            <a
              class="mt-6 text-primary text-sm font-semibold hover:underline"
              href="{{ route('benhnhanlog') }}"
              >Quản lý tất cả lịch hẹn</a
            >
          </div>
        </main>
      </div>
@endsection

@push('scripts')
@if(isset($appointment) && $appointment)
@php
    $calendarPayload = [
        'id' => $appointment->id,
        'dateStr' => $appointment->dateBooking ? \Carbon\Carbon::parse($appointment->dateBooking)->format('Ymd') : now()->format('Ymd'),
        'timeStr' => str_replace(':', '', substr((string) ($appointment->timeBooking ?? '08:00:00'), 0, 5)) . '00',
        'doctorName' => $appointment->doctor->user->name ?? 'Bác sĩ',
        'specName' => $appointment->doctor->specialization->name ?? '',
        'location' => trim(($appointment->doctor->clinic->name ?? 'HealthBooker') . (($appointment->doctor->clinic->address ?? '') ? ' - ' . $appointment->doctor->clinic->address : '')),
    ];
@endphp
<script>
const calendarPayload = @json($calendarPayload);
document.getElementById('addToCalendarBtn')?.addEventListener('click', function () {
    const { id, dateStr, timeStr, doctorName, specName, location } = calendarPayload;
    const endHour = String(Math.min(23, parseInt(timeStr.slice(0, 2), 10) + 1)).padStart(2, '0') + timeStr.slice(2);

    const ics = [
        'BEGIN:VCALENDAR',
        'VERSION:2.0',
        'PRODID:-//HealthBooker//Booking//VI',
        'BEGIN:VEVENT',
        `UID:healthbooker-${id}@healthbooker.anubis.id.vn`,
        `DTSTART:${dateStr}T${timeStr}`,
        `DTEND:${dateStr}T${endHour}`,
        `SUMMARY:Kham benh voi BS. ${doctorName}${specName ? ' (' + specName + ')' : ''}`,
        `LOCATION:${location}`,
        `DESCRIPTION:Ma lich hen #${id}`,
        'END:VEVENT',
        'END:VCALENDAR'
    ].join('\r\n');

    const blob = new Blob([ics], { type: 'text/calendar;charset=utf-8' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = `lich-kham-${id}.ics`;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);
});
</script>
@endif
@endpush