<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\User;
use App\Models\DoctorUser;
use App\Models\Feedback;
use App\Models\Specialization;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    private function resolveDateRange(Request $request): array
    {
        $filter = $request->get('filter', 'month');
        $startDate = Carbon::now()->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();

        switch ($filter) {
            case 'today':
                $startDate = Carbon::today();
                $endDate = Carbon::today()->endOfDay();
                break;
            case 'week':
                $startDate = Carbon::now()->startOfWeek();
                $endDate = Carbon::now()->endOfWeek();
                break;
            case 'month':
                $startDate = Carbon::now()->startOfMonth();
                $endDate = Carbon::now()->endOfMonth();
                break;
            case 'year':
                $startDate = Carbon::now()->startOfYear();
                $endDate = Carbon::now()->endOfYear();
                break;
            case 'custom':
                $startDate = $request->get('start_date')
                    ? Carbon::parse($request->get('start_date'))->startOfDay()
                    : Carbon::now()->startOfMonth();
                $endDate = $request->get('end_date')
                    ? Carbon::parse($request->get('end_date'))->endOfDay()
                    : Carbon::now()->endOfMonth();
                break;
        }

        return [$filter, $startDate, $endDate];
    }

    public function index(Request $request)
    {
        [$filter, $startDate, $endDate] = $this->resolveDateRange($request);
        
        // Lấy thống kê chính
        $stats = $this->getMainStats($startDate, $endDate);
        
        // Lấy thống kê cuộc hẹn theo tuần
        $weekly = $this->getWeeklyAppointments();
        $weeklyAppointments = $weekly['days'];
        $weeklyMax = $weekly['max'];
        
        // Lấy thống kê chuyên khoa phổ biến
        $specializationStats = $this->getSpecializationStats($startDate, $endDate);
        
        // Lấy danh sách bác sĩ tiêu biểu
        $topDoctors = $this->getTopDoctors($startDate, $endDate);
        
        return view('admin.manage-reports', compact(
            'stats',
            'weeklyAppointments',
            'weeklyMax',
            'specializationStats',
            'topDoctors',
            'filter',
            'startDate',
            'endDate'
        ));
    }
    
    private function getMainStats($startDate, $endDate)
    {
        // Tổng cuộc hẹn
        $totalAppointments = Patient::whereBetween('created_at', [$startDate, $endDate])->count();
        $activeAppointments = Patient::whereBetween('created_at', [$startDate, $endDate])
            ->where('statusId', '!=', 4)
            ->count();
        
        // Tổng cuộc hẹn tháng trước để tính %
        $previousStartDate = Carbon::parse($startDate)->subMonth();
        $previousEndDate = Carbon::parse($endDate)->subMonth();
        $previousAppointments = Patient::whereBetween('created_at', [$previousStartDate, $previousEndDate])->count();
        $previousActiveAppointments = Patient::whereBetween('created_at', [$previousStartDate, $previousEndDate])
            ->where('statusId', '!=', 4)
            ->count();
        
        $appointmentGrowth = $previousAppointments > 0 
            ? (($totalAppointments - $previousAppointments) / $previousAppointments) * 100 
            : ($totalAppointments > 0 ? 100 : 0);
        
        // Bệnh nhân mới (users có role bệnh nhân)
        $newPatients = User::where('roleId', 3)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();
            
        $previousPatients = User::where('roleId', 3)
            ->whereBetween('created_at', [$previousStartDate, $previousEndDate])
            ->count();
            
        $patientGrowth = $previousPatients > 0
            ? (($newPatients - $previousPatients) / $previousPatients) * 100
            : ($newPatients > 0 ? 100 : 0);
        
        // Doanh thu ước tính (chỉ tính lịch chưa hủy, đơn giá 500,000 VND/lượt)
        $revenue = $activeAppointments * 500000;
        $previousRevenue = $previousActiveAppointments * 500000;
        
        $revenueGrowth = $previousRevenue > 0
            ? (($revenue - $previousRevenue) / $previousRevenue) * 100
            : ($revenue > 0 ? 100 : 0);
        
        // Đánh giá trung bình từ dữ liệu thực tế trong DB
        $periodReviews = Feedback::whereBetween('created_at', [$startDate, $endDate]);
        $totalReviews = (clone $periodReviews)->count();
        $averageRating = $totalReviews > 0
            ? round((float) (clone $periodReviews)->avg('rating'), 1)
            : 0.0;

        if ($totalReviews === 0) {
            $totalReviews = Feedback::count();
            $averageRating = $totalReviews > 0
                ? round((float) Feedback::avg('rating'), 1)
                : 0.0;
        }
        
        return [
            'totalAppointments' => $totalAppointments,
            'appointmentGrowth' => $appointmentGrowth,
            'newPatients' => $newPatients,
            'patientGrowth' => $patientGrowth,
            'revenue' => $revenue,
            'revenueGrowth' => $revenueGrowth,
            'averageRating' => $averageRating,
            'totalReviews' => $totalReviews,
        ];
    }
    
    private function getWeeklyAppointments()
    {
        $startOfWeek = Carbon::now()->startOfWeek();
        $counts = [];
        $daysMeta = [];
        
        for ($i = 0; $i < 7; $i++) {
            $date = $startOfWeek->copy()->addDays($i);
            $count = Patient::whereDate('dateBooking', $date)
                ->where('statusId', '!=', 4)
                ->count();
            $counts[] = $count;
            $daysMeta[] = [
                'day' => $date->format('D'),
                'dayName' => $this->getVietnameseDayName($date->dayOfWeek),
                'count' => $count,
            ];
        }

        $maxCount = max($counts ?: [0]);
        $chartMax = max(4, (int) (ceil($maxCount / 4) * 4));

        $days = array_map(function ($item) use ($chartMax) {
            $item['percentage'] = $chartMax > 0 ? round(($item['count'] / $chartMax) * 100, 1) : 0;
            return $item;
        }, $daysMeta);
        
        return [
            'days' => $days,
            'max' => $chartMax,
        ];
    }
    
    private function getVietnameseDayName($dayOfWeek)
    {
        $days = ['CN', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7'];
        return $days[$dayOfWeek];
    }
    
    private function getSpecializationStats($startDate, $endDate)
    {
        $stats = Specialization::withCount(['patients' => function($query) use ($startDate, $endDate) {
            $query->whereBetween('patients.created_at', [$startDate, $endDate]);
        }])->get();
        
        $total = $stats->sum('patients_count');
        
        return $stats->map(function($specialization) use ($total) {
            return [
                'name' => $specialization->name,
                'count' => $specialization->patients_count,
                'percentage' => $total > 0 ? ($specialization->patients_count / $total) * 100 : 0,
            ];
        })->sortByDesc('percentage')->take(5);
    }
    
    private function getTopDoctors($startDate, $endDate)
    {
        $doctors = DoctorUser::with(['user', 'specialization'])
            ->withCount(['patients' => function ($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate])
                    ->where('statusId', '!=', 4);
            }])
            ->withAvg('feedbacks', 'rating')
            ->orderByDesc('patients_count')
            ->take(10)
            ->get();
        
        return $doctors->map(function ($doctor) {
            $doctorName = $doctor->user?->name ?? 'Chưa cập nhật';
            $revenue = $doctor->patients_count * 500000;
            
            return [
                'id' => $doctor->id,
                'name' => $doctorName,
                'avatar' => $doctor->user?->avatar_url ?? asset('images/default-avatar.jpg'),
                'initials' => $this->getInitials($doctorName),
                'specialization' => $doctor->specialization?->name ?? 'Chưa cập nhật',
                'appointments_count' => $doctor->patients_count,
                'rating' => $doctor->feedbacks_avg_rating ? round((float) $doctor->feedbacks_avg_rating, 1) : 0.0,
                'revenue' => $revenue,
            ];
        });
    }
    
    private function getInitials($name)
    {
        $words = array_filter(explode(' ', trim((string) $name)));
        $initials = '';
        
        foreach ($words as $word) {
            $initials .= mb_strtoupper(mb_substr($word, 0, 1));
            if (mb_strlen($initials) >= 2) break;
        }
        
        return $initials ?: 'BS';
    }
    
    public function export(Request $request)
    {
        [$filter, $startDate, $endDate] = $this->resolveDateRange($request);
        $stats = $this->getMainStats($startDate, $endDate);
        $topDoctors = $this->getTopDoctors($startDate, $endDate);

        $appointments = Patient::with(['doctor.user', 'doctor.specialization', 'status'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderByDesc('dateBooking')
            ->get();

        $filename = 'bao-cao-healthbooker-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($startDate, $endDate, $stats, $topDoctors, $appointments) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['BÁO CÁO THỐNG KÊ HEALTHBOOKER']);
            fputcsv($out, ['Kỳ báo cáo', $startDate->format('d/m/Y') . ' - ' . $endDate->format('d/m/Y')]);
            fputcsv($out, []);

            fputcsv($out, ['TỔNG QUAN KPI']);
            fputcsv($out, ['Tổng cuộc hẹn', $stats['totalAppointments']]);
            fputcsv($out, ['Bệnh nhân mới', $stats['newPatients']]);
            fputcsv($out, ['Doanh thu ước tính (VND)', $stats['revenue']]);
            fputcsv($out, ['Đánh giá trung bình', $stats['averageRating'] . '/5 (' . $stats['totalReviews'] . ' lượt)']);
            fputcsv($out, []);

            fputcsv($out, ['TOP BÁC SĨ TIÊU BIỂU']);
            fputcsv($out, ['Bác sĩ', 'Chuyên khoa', 'Số lịch hẹn', 'Đánh giá TB', 'Doanh thu ước tính (VND)']);
            foreach ($topDoctors as $doc) {
                fputcsv($out, [
                    'BS. ' . $doc['name'],
                    $doc['specialization'],
                    $doc['appointments_count'],
                    number_format($doc['rating'], 1),
                    $doc['revenue'],
                ]);
            }
            fputcsv($out, []);

            fputcsv($out, ['DANH SÁCH LỊCH HẸN TRONG KỲ']);
            fputcsv($out, ['Mã lịch', 'Bệnh nhân', 'Số điện thoại', 'Email', 'Bác sĩ', 'Chuyên khoa', 'Ngày khám', 'Giờ khám', 'Trạng thái']);
            foreach ($appointments as $item) {
                fputcsv($out, [
                    '#' . $item->id,
                    $item->name,
                    $item->phone,
                    $item->email,
                    $item->doctor?->user?->name ? 'BS. ' . $item->doctor->user->name : 'N/A',
                    $item->doctor?->specialization?->name ?? 'N/A',
                    $item->dateBooking ? Carbon::parse($item->dateBooking)->format('d/m/Y') : '',
                    $item->timeBooking,
                    $item->status?->name ?? ('Status ' . $item->statusId),
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}