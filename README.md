# HealthBooker — Clinic & Doctor Appointment Booking

[![Live Demo](https://img.shields.io/badge/Live%20Demo-healthbooker.anubis.id.vn-0284c7?style=for-the-badge)](https://healthbooker.anubis.id.vn)
[![Laravel 12](https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com/)
[![Docker](https://img.shields.io/badge/Docker-MariaDB-2496ED?style=for-the-badge&logo=docker&logoColor=white)](https://www.docker.com/)
[![Portfolio](https://img.shields.io/badge/Portfolio-iloilee.xyz-0f172a?style=for-the-badge)](https://iloilee.xyz)

[🇻🇳 Tiếng Việt](#tiếng-việt) · [🇬🇧 English](#english)

---

## Tiếng Việt

**HealthBooker** là nền tảng đặt lịch khám bệnh trực tuyến full-stack được xây dựng bằng **Laravel 12, Tailwind CSS v4 & MariaDB** đóng gói trên **Docker**, hỗ trợ đầy đủ 3 vai trò: **Bệnh nhân, Bác sĩ và Quản trị viên (Admin)**.

- **Bản chạy thử (Live Demo):** https://healthbooker.anubis.id.vn
- **Portfolio:** https://iloilee.xyz

### ✨ Tính năng nổi bật
- **Cổng 3 vai trò (RBAC):** Phân quyền tách biệt cho **Bệnh nhân**, **Bác sĩ** và **Admin**, hỗ trợ đăng nhập **Google OAuth**, bảo vệ **Cloudflare Turnstile**, phiên đăng nhập lưu DB mã hóa và giao diện **Sáng / Tối (Dark/Light)**.
- **Đặt lịch khám nhanh:** Lọc danh sách **40 bác sĩ** theo chuyên khoa/giới tính, chọn khung giờ trống theo lịch làm việc, tự động điền hồ sơ sức khỏe và đánh giá sau khám.
- **Bảng điều khiển Bác sĩ & Admin:** Quản lý bác sĩ, bệnh nhân, lịch hẹn, chuyên khoa, báo cáo thống kê và câu hỏi thường gặp (FAQ).

### 🛠 Công nghệ sử dụng
- **Backend:** PHP · Laravel 12
- **Frontend:** Blade · Tailwind CSS v4 · Vite
- **Cơ sở dữ liệu & Hạ tầng:** MariaDB 10.11 · Docker Compose · Cloudflare Tunnel
- **Bảo mật:** Google OAuth · Cloudflare Turnstile · Encrypted DB Sessions

### 🚀 Chạy thử trên máy (Local Quick Start)
```bash
cp .env.example .env
# Cấu hình APP_KEY, DB_PASSWORD và các biến môi trường cần thiết trong .env
docker compose up -d --build
docker compose exec web php artisan migrate --seed
```

> **Lưu ý:** Đây là dự án đồ án học phần được mở public mã nguồn để phục vụ tham khảo và đánh giá kỹ thuật (không chứa dữ liệu người dùng thật).

---

## English

**HealthBooker** is a full-stack medical appointment booking platform built with **Laravel 12, Tailwind CSS v4, and MariaDB** in **Docker**, supporting **Patient, Doctor, and Admin** portals.

- **Live Demo:** https://healthbooker.anubis.id.vn
- **Portfolio:** https://iloilee.xyz

### ✨ Key Features
- **3-Role Portal (RBAC):** Dedicated workflows for **Patient, Doctor, and Admin** with **Google OAuth**, **Cloudflare Turnstile**, encrypted database sessions, and **Dark/Light** mode.
- **Fast Doctor Booking:** Filter **40 doctors** by specialty or gender, pick real-time available slots, autofill health profiles, and submit post-visit reviews.
- **Clinic Admin Dashboard:** Manage doctors, patients, schedules, specialties, reports, and FAQs.

### 🛠 Tech Stack
- **Backend:** PHP · Laravel 12
- **Frontend:** Blade · Tailwind CSS v4 · Vite
- **Database & Infra:** MariaDB 10.11 · Docker Compose · Cloudflare Tunnel

### 🚀 Local Quick Start
```bash
cp .env.example .env
# Configure APP_KEY, DB_PASSWORD, and required variables in .env
docker compose up -d --build
docker compose exec web php artisan migrate --seed
```

> **Note:** Academic coursework project open-sourced for portfolio and technical review purposes (contains seed/demo data only).

---

Part of [iloilee.xyz](https://iloilee.xyz) portfolio · Developed by **Le Huu Loi (iloilee)**
