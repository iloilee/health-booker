<?php

namespace App\Http\Controllers;

use App\Models\DoctorUser;
use App\Models\Patient;
use App\Models\Schedule;
use App\Models\Specialization;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        // Kiểm tra user đã đăng nhập chưa
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập để đặt lịch');
        }

        // Kiểm tra role - so sánh với tên role 'PATIENT'
        $user = Auth::user();
        
        Log::info('Booking access attempt', [
            'user_id' => $user->id,
            'role' => $user->role ? $user->role->name : 'no role'
        ]);
        
        if (!$user->role || $user->role->name !== 'PATIENT') {
            return redirect()->route('home')
                ->with('error', 'Chỉ bệnh nhân mới có thể đặt lịch khám');
        }

        $query = DoctorUser::with(['user', 'specialization', 'clinic']);

        // **THAY ĐỔI: Filter by doctor ID if specified**
        if ($request->filled('doctor')) {
            $query->where('id', $request->doctor);
        }

        // Filter by specialty
        if ($request->filled('specialty')) {
            $query->where('specializationId', $request->specialty);
        }

        // Filter by gender
        if ($request->filled('gender') && $request->gender !== 'all') {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('gender', $request->gender);
            });
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('user', function($subQ) use ($search) {
                    $subQ->where('name', 'like', "%{$search}%");
                })->orWhereHas('specialization', function($subQ) use ($search) {
                    $subQ->where('name', 'like', "%{$search}%");
                });
            });
        }

        $doctors = $query->paginate(10)->withQueryString();
        $specializations = Specialization::all();

        // Lấy thông tin user đang đăng nhập
        $currentUser = Auth::user();
        $patient = Patient::where('email', $currentUser->email)->first();
        $date_of_birth = $patient?->date_of_birth;

        // **THAY ĐỔI: Truyền thêm selectedDoctorId cho view**
        return view('patients.booking', compact('doctors', 'specializations', 'currentUser', 'date_of_birth', 'request'));
    }

    public function getSchedules($doctorId, Request $request)
    {
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        $schedules = Schedule::where('doctorId', $doctorId)
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->where('date', '>=', now()->toDateString())
            ->whereRaw('sumBooking < maxBooking')
            ->get()
            ->groupBy('date');

        return response()->json([
            'schedules' => $schedules,
            'month' => $month,
            'year' => $year
        ]);
    }

    public function getAvailableTimes($doctorId, Request $request)
    {
        $date = $request->input('date');

        $schedules = Schedule::where('doctorId', $doctorId)
            ->where('date', $date)
            ->whereRaw('sumBooking < maxBooking')
            ->orderBy('time')
            ->get();

        return response()->json([
            'times' => $schedules->map(function($schedule) {
                return [
                    'id' => $schedule->id,
                    'time' => $schedule->time,
                    'available' => $schedule->maxBooking - $schedule->sumBooking,
                    'is_full' => $schedule->sumBooking >= $schedule->maxBooking
                ];
            })
        ]);
    }

    public function confirm(Request $request)
    {
        $request->validate([
            'doctorId' => 'required|exists:doctor_users,id',
            'scheduleId' => 'required|exists:schedules,id',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email',
            'gender' => 'nullable|string',
            'date_of_birth' => 'nullable|string',
            'address' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            // Lấy thông tin schedule và khóa dòng chống đặt quá số chỗ
            $schedule = Schedule::where('id', $request->scheduleId)
                ->lockForUpdate()
                ->firstOrFail();

            if ((int) $schedule->doctorId !== (int) $request->doctorId) {
                DB::rollBack();
                return back()->with('error', 'Lịch khám không khớp với bác sĩ đã chọn.');
            }

            // Kiểm tra còn chỗ trống không
            if ($schedule->sumBooking >= $schedule->maxBooking) {
                DB::rollBack();
                return back()->with('error', 'Lịch khám này đã hết chỗ. Vui lòng chọn lịch khác.');
            }

            // Lấy status mặc định (PENDING)
            $status = Status::where('name', 'PENDING')
                ->orWhere('name', 'Chờ xác nhận')
                ->first();

            // Tạo patient booking
            $patient = Patient::create([
                'userId' => Auth::id(),
                'doctorId' => $request->doctorId,
                'statusId' => $status->id ?? 1,
                'name' => $request->name,
                'phone' => $request->phone,
                'email' => $request->email,
                'gender' => $request->gender,
                'date_of_birth' => $request->date_of_birth,
                'address' => $request->address,
                'description' => $request->description,
                'dateBooking' => $schedule->date,
                'timeBooking' => $schedule->time,
            ]);

            // Tăng sumBooking
            $schedule->increment('sumBooking');

            DB::commit();

            if (config('mail.default') === 'smtp' && config('mail.mailers.smtp.username') && !empty($patient->email)) {
                try {
                    $patient->load(['doctor.user', 'doctor.specialization', 'doctor.clinic']);
                    Mail::send('emails.booking-confirmed', ['appointment' => $patient], function ($message) use ($patient) {
                        $message->to($patient->email, $patient->name)
                            ->subject('Xác nhận đặt lịch khám #' . $patient->id . ' - HealthBooker');
                    });
                } catch (\Throwable $mailEx) {
                    Log::warning('Booking confirmation email failed: ' . $mailEx->getMessage());
                }
            }

            return redirect()->route('datlichthanhcong', ['id' => $patient->id])
                ->with('success', 'Đặt lịch khám thành công! Chúng tôi sẽ liên hệ với bạn sớm.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Booking error: ' . $e->getMessage());
            return back()->with('error', 'Có lỗi xảy ra khi đặt lịch. Vui lòng thử lại.');
        }
    }

    public function success(Request $request)
    {
        $user = Auth::user();
        $appointmentQuery = Patient::with(['doctor.user', 'doctor.specialization', 'doctor.clinic'])
            ->where(function ($query) use ($user) {
                $query->where('userId', $user->id)
                    ->orWhere(function ($q) use ($user) {
                        $q->whereNull('userId')->where('email', $user->email);
                    });
            });

        if ($request->filled('id')) {
            $appointment = (clone $appointmentQuery)->where('id', $request->query('id'))->first();
        } else {
            $appointment = $appointmentQuery->latest('created_at')->first();
        }

        return view('patients.datlichthanhcong', compact('appointment'));
    }
}