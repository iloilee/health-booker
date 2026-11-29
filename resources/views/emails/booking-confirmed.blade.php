<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <title>Xác nhận đặt lịch khám - HealthBooker</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f6f7f8; color: #0f172a; padding: 24px;">
    <div style="max-width: 560px; margin: 0 auto; background: #ffffff; border-radius: 12px; padding: 24px; border: 1px solid #e2e8f0;">
        <h2 style="margin-top: 0; color: #137fec;">HealthBooker — Xác nhận đặt lịch khám #{{ $appointment->id }}</h2>
        <p>Xin chào <strong>{{ $appointment->name }}</strong>,</p>
        <p>Lịch hẹn khám bệnh của bạn đã được ghi nhận trên hệ thống HealthBooker với thông tin sau:</p>
        <table style="width: 100%; border-collapse: collapse; margin: 16px 0; font-size: 14px;">
            <tr>
                <td style="padding: 8px 0; color: #64748b;">Bác sĩ:</td>
                <td style="padding: 8px 0; font-weight: bold;">BS. {{ $appointment->doctor?->user?->name ?? 'Bác sĩ' }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #64748b;">Chuyên khoa:</td>
                <td style="padding: 8px 0;">{{ $appointment->doctor?->specialization?->name ?? 'Chưa cập nhật' }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #64748b;">Thời gian:</td>
                <td style="padding: 8px 0; font-weight: bold;">
                    {{ substr((string) $appointment->timeBooking, 0, 5) }} -
                    {{ $appointment->dateBooking ? \Carbon\Carbon::parse($appointment->dateBooking)->format('d/m/Y') : '' }}
                </td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #64748b;">Địa điểm:</td>
                <td style="padding: 8px 0;">{{ $appointment->doctor?->clinic?->name ?? 'Phòng khám HealthBooker' }}</td>
            </tr>
        </table>
        <p style="font-size: 13px; color: #475569;">Vui lòng đến trước giờ hẹn 10–15 phút để làm thủ tục. Trân trọng!</p>
    </div>
</body>
</html>
