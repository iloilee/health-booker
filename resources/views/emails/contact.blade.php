<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <title>Tin nhắn liên hệ mới - HealthBooker</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f6f7f8; color: #0f172a; padding: 24px;">
    <div style="max-width: 560px; margin: 0 auto; background: #ffffff; border-radius: 12px; padding: 24px; border: 1px solid #e2e8f0;">
        <h2 style="margin-top: 0; color: #137fec;">Tin nhắn liên hệ mới từ HealthBooker</h2>
        <p><strong>Người gửi:</strong> {{ $contact->name }}</p>
        <p><strong>Email:</strong> {{ $contact->email }}</p>
        <p><strong>Nội dung:</strong></p>
        <div style="background: #f8fafc; padding: 12px 16px; border-radius: 8px; border: 1px solid #e2e8f0; white-space: pre-line;">{{ $contact->message }}</div>
    </div>
</body>
</html>
