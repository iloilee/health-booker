<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\Schedule;
use App\Models\DoctorUser;
use App\Models\Specialization;
use App\Models\User;
use App\Models\Feedback;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class AppointmentController extends Controller
{

    /**
     * Display a listing of appointments for admin.
     */
    public function index(Request $request)
    {
        try {
            // Lấy các tham số tìm kiếm và lọc
            $search = $request->input('search');
            $status = $request->input('status');
            $date = $request->input('date');
            
            // Query chính - ĐƠN GIẢN HÓA
            $query = Patient::with(['doctor.user', 'doctor.specialization'])
                ->orderBy('dateBooking', 'desc')
                ->orderBy('timeBooking', 'desc');

            // Tìm kiếm
            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('phone', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%")
                      ->orWhereHas('doctor.user', function($q2) use ($search) {
                          $q2->where('name', 'LIKE', "%{$search}%");
                      })
                      ->orWhereHas('doctor.specialization', function($q2) use ($search) {
                          $q2->where('name', 'LIKE', "%{$search}%");
                      });
                });
            }

            // Lọc theo trạng thái
            if ($status && $status !== 'all') {
                $statusMap = [
                    'Chờ xác nhận' => 1,
                    'Đã xác nhận' => 2,
                    'Đã hoàn thành' => 3,
                    'Đã hủy' => 4
                ];
                
                if (isset($statusMap[$status])) {
                    $query->where('statusId', $statusMap[$status]);
                }
            }

            // Lọc theo ngày
            if ($date) {
                $query->whereDate('dateBooking', $date);
            }

            // Phân trang
            $appointments = $query->paginate(10)->withQueryString();

            // Thêm statusInfo cho mỗi appointment
            foreach ($appointments as $appointment) {
                $appointment->statusInfo = $this->getStatusText($appointment->statusId);
            }

            // Thống kê
            $totalAppointments = Patient::count();
            
            $today = Carbon::today()->toDateString();
            $appointmentsToday = Patient::whereDate('dateBooking', $today)->count();
            
            $pendingAppointments = Patient::where('statusId', 1)->count();
            
            $monthStart = Carbon::now()->startOfMonth();
            $monthEnd = Carbon::now()->endOfMonth();
            $cancelledThisMonth = Patient::where('statusId', 4)
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->count();

            return view('admin.manage-bookings', compact(
                'appointments',
                'totalAppointments',
                'appointmentsToday',
                'pendingAppointments',
                'cancelledThisMonth',
                'search',
                'status',
                'date'
            ));

        } catch (\Exception $e) {
            \Log::error('Error loading appointments: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Có lỗi xảy ra khi tải dữ liệu lịch hẹn.');
        }
    }

    /**
     * Helper function để lấy text trạng thái
     */
    private function getStatusText($statusId)
    {
        $statuses = [
            1 => ['text' => 'Chờ xác nhận', 'class' => 'amber'],
            2 => ['text' => 'Đã xác nhận', 'class' => 'green'],
            3 => ['text' => 'Đã hoàn thành', 'class' => 'blue'],
            4 => ['text' => 'Đã hủy', 'class' => 'red']
        ];

        return $statuses[$statusId] ?? ['text' => 'Không xác định', 'class' => 'slate'];
    }

    private function authorizeAppointmentAccess(Patient $appointment): bool
    {
        $user = Auth::user();
        $role = $user?->role?->name;

        if ($role === 'ADMIN') {
            return true;
        }

        if ($role === 'DOCTOR') {
            $doctor = DoctorUser::where('doctorId', $user->id)->first();
            return $doctor && (int) $appointment->doctorId === (int) $doctor->id;
        }

        return false;
    }

    private function formatScheduleDate($date): ?string
    {
        return $date ? Carbon::parse($date)->format('Y-m-d') : null;
    }

    /**
     * Xác nhận lịch hẹn (AJAX)
     */
    public function confirm($id)
    {
        try {
            $appointment = Patient::findOrFail($id);

            if (!$this->authorizeAppointmentAccess($appointment)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền xác nhận lịch hẹn này'
                ], 403);
            }
            
            // Chỉ xác nhận lịch ở trạng thái chờ xác nhận
            if ($appointment->statusId != 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Chỉ có thể xác nhận lịch hẹn đang chờ xác nhận'
                ], 400);
            }
            
            $appointment->statusId = 2; // Đã xác nhận
            $appointment->save();

            return response()->json([
                'success' => true,
                'message' => 'Đã xác nhận lịch hẹn thành công',
                'status_text' => 'Đã xác nhận',
                'status_class' => 'green'
            ]);

        } catch (\Exception $e) {
            \Log::error('Error confirming appointment: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi xác nhận lịch hẹn'
            ], 500);
        }
    }

    /**
     * Hủy lịch hẹn (AJAX)
     */
    public function cancel(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'reason' => 'required|string|min:3|max:500'
            ]);
            
            $appointment = Patient::findOrFail($id);

            if (!$this->authorizeAppointmentAccess($appointment)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền hủy lịch hẹn này'
                ], 403);
            }
            
            // Chỉ hủy lịch chưa hoàn thành và chưa hủy
            if ($appointment->statusId == 3 || $appointment->statusId == 4) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không thể hủy lịch hẹn đã hoàn thành hoặc đã hủy'
                ], 400);
            }
            
            DB::transaction(function () use ($appointment, $validated) {
                $locked = Patient::where('id', $appointment->id)->lockForUpdate()->firstOrFail();

                // Giảm số lượng booking trong schedule nếu lịch đang chiếm chỗ (1 hoặc 2)
                if (in_array((int) $locked->statusId, [1, 2], true)) {
                    $schedule = Schedule::where('doctorId', $locked->doctorId)
                        ->whereDate('date', $this->formatScheduleDate($locked->dateBooking))
                        ->where('time', $locked->timeBooking)
                        ->lockForUpdate()
                        ->first();
                    
                    if ($schedule && $schedule->sumBooking > 0) {
                        $schedule->decrement('sumBooking');
                    }
                }
                
                $locked->statusId = 4; // Đã hủy
                $locked->cancellation_reason = $validated['reason']; 
                $locked->save();
            });
            
            return response()->json([
                'success' => true,
                'message' => 'Đã hủy lịch hẹn thành công',
                'status_text' => 'Đã hủy',
                'status_class' => 'red'
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => collect($e->errors())->flatten()->first() ?? 'Lý do hủy không hợp lệ'
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Error cancelling appointment: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi hủy lịch hẹn'
            ], 500);
        }
    }

    /**
     * Bác sĩ từ chối yêu cầu hủy lịch của bệnh nhân (AJAX)
     */
    public function rejectCancellation($id)
    {
        try {
            $appointment = Patient::findOrFail($id);

            if (!$this->authorizeAppointmentAccess($appointment)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền thao tác với lịch hẹn này'
                ], 403);
            }

            if (in_array((int) $appointment->statusId, [3, 4], true)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không thể từ chối yêu cầu cho lịch hẹn đã hoàn thành hoặc đã hủy'
                ], 400);
            }

            $appointment->cancellation_reason = null;
            if ((int) $appointment->statusId === 1) {
                $appointment->statusId = 2;
            }
            $appointment->save();

            return response()->json([
                'success' => true,
                'message' => 'Đã từ chối yêu cầu hủy lịch hẹn'
            ]);
        } catch (\Exception $e) {
            \Log::error('Error rejecting cancellation: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi xử lý yêu cầu'
            ], 500);
        }
    }

    /**
     * Bác sĩ đánh dấu lịch hẹn đã hoàn thành khám (AJAX)
     */
    public function complete($id)
    {
        try {
            $appointment = Patient::findOrFail($id);

            if (!$this->authorizeAppointmentAccess($appointment)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền thao tác với lịch hẹn này'
                ], 403);
            }

            if ((int) $appointment->statusId !== 2) {
                return response()->json([
                    'success' => false,
                    'message' => 'Chỉ có thể hoàn thành lịch hẹn đã xác nhận'
                ], 400);
            }

            $appointment->statusId = 3;
            $appointment->save();

            return response()->json([
                'success' => true,
                'message' => 'Đã đánh dấu hoàn thành khám!'
            ]);
        } catch (\Exception $e) {
            \Log::error('Error completing appointment: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi hoàn thành lịch hẹn'
            ], 500);
        }
    }

    /**
     * Bệnh nhân gửi đánh giá bác sĩ sau khi hoàn thành khám (AJAX)
     */
    public function storeFeedback(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'rating' => 'required|integer|min:1|max:5',
                'content' => 'nullable|string|max:1000',
            ], [
                'rating.required' => 'Vui lòng chọn số sao đánh giá',
                'rating.min' => 'Đánh giá tối thiểu 1 sao',
                'rating.max' => 'Đánh giá tối đa 5 sao',
            ]);

            $user = Auth::user();
            $appointment = Patient::findOrFail($id);

            $isOwner = ((int) $appointment->userId === (int) $user->id)
                || ($appointment->userId === null && $appointment->email === $user->email);

            if (!$isOwner) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền đánh giá lịch hẹn này.'
                ], 403);
            }

            if ((int) $appointment->statusId !== 3) {
                return response()->json([
                    'success' => false,
                    'message' => 'Chỉ có thể đánh giá sau khi hoàn thành khám.'
                ], 400);
            }

            if (Feedback::where('patientId', $appointment->id)->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn đã đánh giá lịch hẹn này rồi.'
                ], 400);
            }

            $feedback = Feedback::create([
                'doctorId' => $appointment->doctorId,
                'patientId' => $appointment->id,
                'timeBooking' => $appointment->timeBooking,
                'dateBooking' => $this->formatScheduleDate($appointment->dateBooking),
                'rating' => (int) $validated['rating'],
                'content' => trim((string) ($validated['content'] ?? '')) ?: null,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Cảm ơn bạn đã gửi đánh giá bác sĩ!',
                'data' => $feedback,
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => collect($e->errors())->flatten()->first() ?? 'Dữ liệu đánh giá không hợp lệ'
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Error storing feedback: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi gửi đánh giá'
            ], 500);
        }
    }

    /**
     * Kiểm tra điều kiện hủy lịch cho bệnh nhân (AJAX)
     */
    public function checkCancelEligibility($id)
    {
        try {
            $user = Auth::user();
            $appointment = Patient::findOrFail($id);

            $isOwner = ((int) $appointment->userId === (int) $user->id)
                || ($appointment->userId === null && $appointment->email === $user->email);

            if (!$isOwner) {
                return response()->json([
                    'canCancel' => false,
                    'message' => 'Bạn không có quyền thao tác với lịch hẹn này.'
                ], 403);
            }

            if (in_array((int) $appointment->statusId, [3, 4], true)) {
                return response()->json([
                    'canCancel' => false,
                    'message' => 'Không thể hủy lịch hẹn đã khám hoặc đã hủy.'
                ]);
            }

            $dateStr = $this->formatScheduleDate($appointment->dateBooking);
            $timeStr = $appointment->timeBooking ? substr((string) $appointment->timeBooking, 0, 8) : '23:59:59';
            if ($dateStr && Carbon::parse($dateStr . ' ' . $timeStr)->isPast()) {
                return response()->json([
                    'canCancel' => false,
                    'message' => 'Không thể hủy lịch hẹn đã qua thời gian khám.'
                ]);
            }

            return response()->json([
                'canCancel' => true
            ]);
        } catch (\Exception $e) {
            \Log::error('Error checking cancel eligibility: ' . $e->getMessage());
            return response()->json([
                'canCancel' => false,
                'message' => 'Không tìm thấy lịch hẹn.'
            ], 404);
        }
    }

    /**
     * Bệnh nhân hủy lịch hẹn (AJAX)
     */
    public function cancelForPatient(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'reason' => 'required|string|min:3|max:500'
            ], [
                'reason.required' => 'Vui lòng nhập lý do hủy lịch',
                'reason.min' => 'Lý do hủy cần tối thiểu 3 ký tự',
            ]);

            $user = Auth::user();
            $appointment = Patient::findOrFail($id);

            $isOwner = ((int) $appointment->userId === (int) $user->id)
                || ($appointment->userId === null && $appointment->email === $user->email);

            if (!$isOwner) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền hủy lịch hẹn này.'
                ], 403);
            }

            if (in_array((int) $appointment->statusId, [3, 4], true)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không thể hủy lịch hẹn đã khám hoặc đã hủy.'
                ], 400);
            }

            $dateStr = $this->formatScheduleDate($appointment->dateBooking);
            $timeStr = $appointment->timeBooking ? substr((string) $appointment->timeBooking, 0, 8) : '23:59:59';
            if ($dateStr && Carbon::parse($dateStr . ' ' . $timeStr)->isPast()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không thể hủy lịch hẹn đã qua thời gian khám.'
                ], 400);
            }

            DB::transaction(function () use ($appointment, $validated, $dateStr) {
                $locked = Patient::where('id', $appointment->id)->lockForUpdate()->firstOrFail();

                if (in_array((int) $locked->statusId, [1, 2], true) && $dateStr) {
                    $schedule = Schedule::where('doctorId', $locked->doctorId)
                        ->whereDate('date', $dateStr)
                        ->where('time', $locked->timeBooking)
                        ->lockForUpdate()
                        ->first();

                    if ($schedule && $schedule->sumBooking > 0) {
                        $schedule->decrement('sumBooking');
                    }
                }

                $locked->statusId = 4;
                $locked->cancellation_reason = $validated['reason'];
                $locked->save();
            });

            return response()->json([
                'success' => true,
                'message' => 'Đã hủy lịch hẹn thành công!'
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => collect($e->errors())->flatten()->first() ?? 'Lý do hủy không hợp lệ'
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Error cancelling patient appointment: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi hủy lịch hẹn'
            ], 500);
        }
    }

    /**
     * Display the specified appointment.
     */
    public function show($id)
    {
        try {
            $appointment = Patient::with([
                'doctor.user',
                'doctor.specialization'
            ])->findOrFail($id);

            if (!$this->authorizeAppointmentAccess($appointment)) {
                abort(403, 'Bạn không có quyền xem lịch hẹn này.');
            }

            // Thêm thông tin trạng thái
            $appointment->statusInfo = $this->getStatusText($appointment->statusId);
            
            return view('admin.appointments.show', compact('appointment'));

        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            throw $e;
        } catch (\Exception $e) {
            \Log::error('Error viewing appointment: ' . $e->getMessage());
            $redirectRoute = Auth::user()?->role?->name === 'DOCTOR' ? 'bacsilog' : 'admin.manage-bookings';
            return redirect()->route($redirectRoute)->with('error', 'Không tìm thấy lịch hẹn.');
        }
    }

    /**
     * Show the form for editing the specified appointment.
     */
    public function edit($id)
    {
        try {
            
            $appointment = Patient::with(['doctor.user', 'doctor.specialization'])->findOrFail($id);
            $appointment->statusInfo = $this->getStatusText($appointment->statusId);
            $doctors = DoctorUser::with('user')->get();
            $specializations = Specialization::all();
            $availableTimes = Schedule::where('doctorId', $appointment->doctorId)
                ->where('date', $appointment->dateBooking)
                ->get(['time', 'maxBooking', 'sumBooking']);
            
            return view('admin.appointments.edit', compact(
                'appointment',
                'doctors',
                'specializations',
                'availableTimes'
            ));

        } catch (\Exception $e) {
            \Log::error('Error loading appointment edit form: ' . $e->getMessage());
            return redirect()->route('admin.manage-bookings')->with('error', 'Không tìm thấy lịch hẹn.');
        }
    }

    /**
     * Lấy thông tin schedule cho một khung giờ cụ thể
     */
    public function getScheduleInfo(Request $request)
    {
        try {
            $request->validate([
                'doctorId' => 'required|exists:doctor_users,id',
                'date' => 'required|date',
                'time' => 'required'
            ]);

            $schedule = Schedule::where('doctorId', $request->doctorId)
                ->where('date', $request->date)
                ->where('time', $request->time)
                ->first();

            if (!$schedule) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy lịch làm việc'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'maxBooking' => $schedule->maxBooking,
                'sumBooking' => $schedule->sumBooking
            ]);

        } catch (\Exception $e) {
            \Log::error('Error getting schedule info: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra'
            ], 500);
        }
    }

    /**
     * Show the form for creating a new appointment.
     */
    public function create()
    {
        try {
            $doctors = DoctorUser::with('user')->get();
            $specializations = Specialization::all();
            
            return view('admin.appointments.create', compact('doctors', 'specializations'));

        } catch (\Exception $e) {
            \Log::error('Error loading create form: ' . $e->getMessage());
            return redirect()->route('admin.manage-bookings')
                ->with('error', 'Có lỗi xảy ra khi tải form tạo lịch hẹn.');
        }
    }

    /**
     * Update the specified appointment in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $appointment = Patient::findOrFail($id);

            // Validate dữ liệu
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:20',
                'gender' => 'required|in:Nam,Nữ,Khác',
                'dateBooking' => 'required|date',
                'timeBooking' => 'required',
                'description' => 'nullable|string|max:500',
                'address' => 'nullable|string|max:255',
                'date_of_birth' => 'nullable|date|before:today',
                'cancellation_reason' => 'nullable|string|max:500',
                'doctorId' => 'required|exists:doctor_users,id',
                'statusId' => 'required|in:1,2,3,4'
            ], [
                'name.required' => 'Vui lòng nhập họ tên bệnh nhân',
                'email.required' => 'Vui lòng nhập email',
                'email.email' => 'Email không hợp lệ',
                'phone.required' => 'Vui lòng nhập số điện thoại',
                'dateBooking.required' => 'Vui lòng chọn ngày hẹn',
                'timeBooking.required' => 'Vui lòng chọn giờ hẹn',
                'doctorId.required' => 'Thiếu thông tin bác sĩ',
                'doctorId.exists' => 'Bác sĩ không tồn tại',
                'statusId.required' => 'Thiếu trạng thái'
            ]);

            if ($validator->fails()) {
                // Nếu là AJAX request
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Vui lòng kiểm tra lại thông tin',
                        'errors' => $validator->errors()
                    ], 422);
                }
                
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            // Format thời gian nếu cần
            $timeBooking = $request->timeBooking;
            if (strlen($timeBooking) == 5) {
                $timeBooking .= ':00';
            }

            $oldDoctorId = (int) $appointment->doctorId;
            $oldDate = $this->formatScheduleDate($appointment->dateBooking);
            $oldTime = (string) $appointment->timeBooking;
            $oldStatus = (int) $appointment->statusId;

            $newDoctorId = (int) $request->doctorId;
            $newDate = Carbon::parse($request->dateBooking)->format('Y-m-d');
            $newStatus = (int) $request->statusId;

            $slotChanged = ($oldDoctorId !== $newDoctorId)
                || ($oldDate !== $newDate)
                || (substr($oldTime, 0, 5) !== substr((string) $timeBooking, 0, 5));

            $wasCancelled = ($oldStatus === 4);
            $willBeCancelled = ($newStatus === 4);

            $errorMessage = null;

            DB::transaction(function () use (
                $request,
                $appointment,
                $timeBooking,
                $oldDoctorId,
                $oldDate,
                $oldTime,
                $newDoctorId,
                $newDate,
                $slotChanged,
                $wasCancelled,
                $willBeCancelled,
                &$errorMessage
            ) {
                $locked = Patient::where('id', $appointment->id)->lockForUpdate()->firstOrFail();

                $newSchedule = null;
                if ($slotChanged || ($wasCancelled && !$willBeCancelled)) {
                    $newSchedule = Schedule::where('doctorId', $newDoctorId)
                        ->whereDate('date', $newDate)
                        ->where('time', $timeBooking)
                        ->lockForUpdate()
                        ->first();

                    if (!$newSchedule) {
                        $errorMessage = 'Bác sĩ không có lịch làm việc vào khung giờ này';
                        return;
                    }

                    if ($newSchedule->sumBooking >= $newSchedule->maxBooking) {
                        $errorMessage = 'Khung giờ này đã đủ số lượng bệnh nhân tối đa';
                        return;
                    }
                }

                if (!$wasCancelled && ($willBeCancelled || $slotChanged)) {
                    $oldSchedule = Schedule::where('doctorId', $oldDoctorId)
                        ->whereDate('date', $oldDate)
                        ->where('time', $oldTime)
                        ->lockForUpdate()
                        ->first();

                    if ($oldSchedule && $oldSchedule->sumBooking > 0) {
                        $oldSchedule->decrement('sumBooking');
                    }
                }

                if (!$willBeCancelled && ($wasCancelled || $slotChanged) && $newSchedule) {
                    $newSchedule->increment('sumBooking');
                }

                $locked->update([
                    'doctorId' => $newDoctorId,
                    'name' => $request->name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'gender' => $request->gender,
                    'date_of_birth' => $request->date_of_birth,
                    'address' => $request->address,
                    'dateBooking' => $newDate,
                    'timeBooking' => $timeBooking,
                    'description' => $request->description,
                    'statusId' => $request->statusId,
                    'cancellation_reason' => $willBeCancelled ? $request->cancellation_reason : null,
                    'updated_at' => Carbon::now()
                ]);
            });

            if ($errorMessage !== null) {
                if ($request->ajax() || $request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $errorMessage
                    ], 400);
                }

                return redirect()->back()
                    ->with('error', $errorMessage)
                    ->withInput();
            }

            // Nếu là AJAX request
            if ($request->ajax() || $request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Cập nhật lịch hẹn thành công!'
                ]);
            }

            return redirect()->route('admin.manage-bookings')
                ->with('success', 'Cập nhật lịch hẹn thành công!');

        } catch (\Exception $e) {
            \Log::error('Error updating appointment: ' . $e->getMessage());
            
            if ($request->ajax() || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Có lỗi xảy ra khi cập nhật lịch hẹn'
                ], 500);
            }
            
            return redirect()->back()
                ->with('error', 'Có lỗi xảy ra khi cập nhật lịch hẹn')
                ->withInput();
        }
    }

    /**
     * Store a newly created appointment in storage.
     */
    public function store(Request $request)
    {
        $wantsJson = $request->expectsJson() || $request->ajax();

        try {
            $user = Auth::user();
            $isDoctor = $user?->role?->name === 'DOCTOR';
            $payload = $request->all();

            if ($isDoctor) {
                $doctor = DoctorUser::where('doctorId', $user->id)->first();
                if (!$doctor) {
                    return $wantsJson
                        ? response()->json(['success' => false, 'message' => 'Không tìm thấy hồ sơ bác sĩ'], 403)
                        : abort(403, 'Không tìm thấy hồ sơ bác sĩ');
                }
                $payload['doctorId'] = $doctor->id;
                $payload['statusId'] = $payload['statusId'] ?? 2;
            }

            // Validate dữ liệu đầu vào
            $validator = Validator::make($payload, [
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:20',
                'gender' => 'required|in:Nam,Nữ,Khác',
                'dateBooking' => 'required|date|after_or_equal:today',
                'timeBooking' => 'required',
                'description' => 'nullable|string|max:500',
                'address' => 'nullable|string|max:255',
                'date_of_birth' => 'nullable|date|before:today',
                'doctorId' => 'required|exists:doctor_users,id',
                'statusId' => 'required|in:1,2,3,4'
            ], [
                'name.required' => 'Vui lòng nhập họ tên bệnh nhân',
                'email.required' => 'Vui lòng nhập email',
                'email.email' => 'Email không hợp lệ',
                'phone.required' => 'Vui lòng nhập số điện thoại',
                'dateBooking.required' => 'Vui lòng chọn ngày hẹn',
                'dateBooking.after_or_equal' => 'Ngày hẹn không được là ngày trong quá khứ',
                'timeBooking.required' => 'Vui lòng chọn giờ hẹn',
                'doctorId.required' => 'Thiếu thông tin bác sĩ',
                'doctorId.exists' => 'Bác sĩ không tồn tại',
                'statusId.required' => 'Thiếu trạng thái'
            ]);

            if ($validator->fails()) {
                if ($wantsJson) {
                    return response()->json([
                        'success' => false,
                        'message' => $validator->errors()->first(),
                        'errors' => $validator->errors()
                    ], 422);
                }

                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            // Format thời gian nếu cần
            $timeBooking = $payload['timeBooking'];
            if (strlen($timeBooking) == 5) {
                $timeBooking .= ':00';
            }

            $dateBooking = Carbon::parse($payload['dateBooking'])->format('Y-m-d');
            $errorMessage = null;
            $appointment = null;

            DB::transaction(function () use ($payload, $dateBooking, $timeBooking, &$errorMessage, &$appointment) {
                // Kiểm tra lịch làm việc của bác sĩ
                $schedule = Schedule::where('doctorId', $payload['doctorId'])
                    ->whereDate('date', $dateBooking)
                    ->where('time', $timeBooking)
                    ->lockForUpdate()
                    ->first();

                if (!$schedule) {
                    $errorMessage = 'Bác sĩ không có lịch làm việc vào khung giờ này';
                    return;
                }

                // Kiểm tra số lượng booking đã đạt tối đa chưa
                if ($schedule->sumBooking >= $schedule->maxBooking) {
                    $errorMessage = 'Khung giờ này đã đủ số lượng bệnh nhân tối đa';
                    return;
                }

                // Kiểm tra trùng email hoặc số điện thoại ở khung giờ còn hiệu lực
                $existingAppointment = Patient::where('doctorId', $payload['doctorId'])
                    ->whereDate('dateBooking', $dateBooking)
                    ->where('timeBooking', $timeBooking)
                    ->where('statusId', '!=', 4)
                    ->where(function ($query) use ($payload) {
                        $query->where('email', $payload['email'])
                            ->orWhere('phone', $payload['phone']);
                    })
                    ->first();

                if ($existingAppointment) {
                    $errorMessage = 'Email hoặc số điện thoại đã được đăng ký cho khung giờ này';
                    return;
                }

                $patientUserId = User::where('email', $payload['email'])
                    ->where('roleId', 3)
                    ->value('id');

                // Tạo lịch hẹn mới
                $appointment = Patient::create([
                    'userId' => $patientUserId,
                    'doctorId' => $payload['doctorId'],
                    'name' => $payload['name'],
                    'email' => $payload['email'],
                    'phone' => $payload['phone'],
                    'gender' => $payload['gender'],
                    'date_of_birth' => $payload['date_of_birth'] ?? null,
                    'address' => $payload['address'] ?? null,
                    'dateBooking' => $dateBooking,
                    'timeBooking' => $timeBooking,
                    'description' => $payload['description'] ?? null,
                    'statusId' => $payload['statusId'],
                ]);

                if ((int) $payload['statusId'] !== 4) {
                    $schedule->increment('sumBooking');
                }
            });

            if ($errorMessage !== null) {
                if ($wantsJson) {
                    return response()->json([
                        'success' => false,
                        'message' => $errorMessage
                    ], 400);
                }

                return redirect()->back()
                    ->with('error', $errorMessage)
                    ->withInput();
            }

            if ($wantsJson) {
                return response()->json([
                    'success' => true,
                    'message' => 'Tạo lịch hẹn thành công!',
                    'data' => $appointment
                ], 201);
            }

            return redirect()->route('admin.manage-bookings')
                ->with('success', 'Tạo lịch hẹn thành công!');

        } catch (\Exception $e) {
            \Log::error('Error creating appointment: ' . $e->getMessage());
            if ($wantsJson) {
                return response()->json([
                    'success' => false,
                    'message' => 'Có lỗi xảy ra khi tạo lịch hẹn'
                ], 500);
            }
            return redirect()->back()
                ->with('error', 'Có lỗi xảy ra khi tạo lịch hẹn')
                ->withInput();
        }
    }

    /**
     * Cập nhật trạng thái lịch hẹn (AJAX)
     */
    public function updateStatus(Request $request)
    {
        try {
            $request->validate([
                'id' => 'required|exists:patients,id',
                'status' => 'required|in:1,2,3,4',
                'reason' => 'nullable|string|max:500'
            ]);

            $appointment = Patient::findOrFail($request->id);
            $oldStatus = $appointment->statusId;
            
            // Cập nhật trạng thái
            $appointment->statusId = $request->status;
            
            // Lưu lý do nếu có
            if ($request->has('reason') && !empty($request->reason)) {
                $appointment->cancellation_reason = $request->reason;
            }
            
            // Xóa lý do nếu không phải trạng thái hủy
            if ($request->status != 4) {
                $appointment->cancellation_reason = null;
            }
            
            $appointment->save();

            // Cập nhật schedule nếu thay đổi sang/từ hủy
            $schedule = Schedule::where('doctorId', $appointment->doctorId)
                ->whereDate('date', $this->formatScheduleDate($appointment->dateBooking))
                ->where('time', $appointment->timeBooking)
                ->first();

            if ($schedule) {
                if (in_array((int) $oldStatus, [1, 2], true) && (int) $request->status === 4 && $schedule->sumBooking > 0) {
                    $schedule->decrement('sumBooking');
                } elseif ((int) $oldStatus === 4 && in_array((int) $request->status, [1, 2, 3], true)) {
                    $schedule->increment('sumBooking');
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật trạng thái thành công',
                'status_text' => $this->getStatusText($request->status)['text'],
                'status_class' => $this->getStatusText($request->status)['class']
            ]);

        } catch (\Exception $e) {
            \Log::error('Error updating appointment status: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Xóa lịch hẹn
     */
    public function destroy($id)
    {
        try {
            $appointment = Patient::findOrFail($id);
            
            // Giảm số lượng booking trong schedule nếu lịch đang chiếm chỗ
            if (in_array((int) $appointment->statusId, [1, 2], true)) {
                $schedule = Schedule::where('doctorId', $appointment->doctorId)
                    ->whereDate('date', $this->formatScheduleDate($appointment->dateBooking))
                    ->where('time', $appointment->timeBooking)
                    ->first();
                
                if ($schedule && $schedule->sumBooking > 0) {
                    $schedule->decrement('sumBooking');
                }
            }
            
            $appointment->delete();

            return response()->json([
                'success' => true,
                'message' => 'Đã xóa lịch hẹn thành công'
            ]);

        } catch (\Exception $e) {
            \Log::error('Error deleting appointment: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi xóa lịch hẹn'
            ], 500);
        }
    }

    /**
     * Lấy danh sách giờ khả dụng của bác sĩ
     */
    public function getAvailableTimes(Request $request)
    {
        try {
            $request->validate([
                'doctorId' => 'required|exists:doctor_users,id',
                'date' => 'required|date'
            ]);

            $availableTimes = Schedule::where('doctorId', $request->doctorId)
                ->where('date', $request->date)
                ->where('maxBooking', '>', DB::raw('sumBooking'))
                ->get(['time', 'maxBooking', 'sumBooking']);

            return response()->json([
                'success' => true,
                'times' => $availableTimes
            ]);

        } catch (\Exception $e) {
            \Log::error('Error getting available times: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra'
            ], 500);
        }
    }
}