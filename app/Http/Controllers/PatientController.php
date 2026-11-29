<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\ExtraInfo;

class PatientController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $ownershipFilter = function ($query) use ($user) {
            $query->where('userId', $user->id)
                ->orWhere(function ($q) use ($user) {
                    $q->whereNull('userId')->where('email', $user->email);
                });
        };

        // Lấy danh sách cuộc hẹn sắp tới
        $upcomingAppointments = Patient::with(['doctor.user', 'doctor.specialization', 'status', 'feedbacks'])
            ->where($ownershipFilter)
            ->whereDate('dateBooking', '>=', now()->format('Y-m-d'))
            ->whereNull('cancellation_reason')
            ->orderBy('dateBooking')
            ->orderBy('timeBooking')
            ->take(5)
            ->get();

        // Lấy lịch sử khám bệnh
        $medicalHistory = Patient::with(['doctor.user', 'doctor.specialization', 'status', 'feedbacks'])
            ->where($ownershipFilter)
            ->whereDate('dateBooking', '<', now()->format('Y-m-d'))
            ->whereNull('cancellation_reason')
            ->orderBy('dateBooking', 'desc')
            ->take(10)
            ->get();

        return view('auth.benhnhanlog', compact('user', 'upcomingAppointments', 'medicalHistory'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    // public function show()
    // {
    //     $user = auth()->user();

    //     $patient = Patient::with(['extraInfo', 'doctor', 'status', 'user'])
    //         ->where('userId', $user->id)
    //         ->firstOrFail();

    //     // Tạo mã bệnh nhân (ví dụ: HB-2024-{id})
    //     $patientCode = 'HB-' . date('Y') . '-' . str_pad($patient->id, 4, '0', STR_PAD_LEFT);

    //     return view('patients.hososuckhoe', compact('patient', 'patientCode', 'user'));
    // }

    public function show()
    {
        $user = auth()->user();
        
        // Load user với extraInfo
        $user->load('extraInfo');
        
        // Tạo extraInfo nếu chưa có
        if (!$user->extraInfo) {
            $extraInfo = ExtraInfo::create([
                'userId' => $user->id,
                'blood_type' => null,
                'height' => null,
                'weight' => null,
                'moreInfo' => null,
                'historyBreath' => null,
                'patientId' => null, 
            ]);
            
            // Load lại quan hệ
            $user->load('extraInfo');
        }
        
        $ownershipFilter = function ($query) use ($user) {
            $query->where('userId', $user->id)
                ->orWhere(function ($q) use ($user) {
                    $q->whereNull('userId')->where('email', $user->email);
                });
        };

        // Lấy patient MỚI NHẤT để hiển thị thông tin chung
        $latestPatient = Patient::with(['doctor.user', 'doctor.specialization', 'status'])
            ->where($ownershipFilter)
            ->latest('created_at')
            ->first();
        
        // Lấy tất cả patients để hiển thị lịch sử
        $allPatients = Patient::with(['doctor.user', 'doctor.specialization', 'status', 'feedbacks'])
            ->where($ownershipFilter)
            ->orderBy('dateBooking', 'desc')
            ->get();
        
        // Tạo patientCode dựa trên user ID
        $patientCode = 'HB-' . date('Y') . '-' . str_pad($user->id, 4, '0', STR_PAD_LEFT);
        
        return view('patients.hososuckhoe', [
            'user' => $user,
            'latestPatient' => $latestPatient,
            'allPatients' => $allPatients,
            'patientCode' => $patientCode
        ]);
    }

    public function updateHealthProfile(Request $request)
    {
        $validated = $request->validate([
            'blood_type' => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'height' => 'nullable|integer|min:50|max:250',
            'weight' => 'nullable|integer|min:10|max:300',
            'historyBreath' => 'nullable|string|max:1000',
            'moreInfo' => 'nullable|string|max:1000',
        ], [
            'blood_type.in' => 'Nhóm máu không hợp lệ',
            'height.integer' => 'Chiều cao phải là số nguyên (cm)',
            'height.min' => 'Chiều cao tối thiểu 50 cm',
            'height.max' => 'Chiều cao tối đa 250 cm',
            'weight.integer' => 'Cân nặng phải là số nguyên (kg)',
            'weight.min' => 'Cân nặng tối thiểu 10 kg',
            'weight.max' => 'Cân nặng tối đa 300 kg',
        ]);

        $user = auth()->user();

        ExtraInfo::updateOrCreate(
            ['userId' => $user->id],
            [
                'blood_type' => $validated['blood_type'] ?: null,
                'height' => $validated['height'] ?? null,
                'weight' => $validated['weight'] ?? null,
                'historyBreath' => trim((string) ($validated['historyBreath'] ?? '')) ?: null,
                'moreInfo' => trim((string) ($validated['moreInfo'] ?? '')) ?: null,
            ]
        );

        return redirect()->route('hososuckhoe')
            ->with('success', 'Đã cập nhật hồ sơ sức khỏe thành công!');
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}
