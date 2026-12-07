<?php

namespace App\Http\Controllers;

use Socialite;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite as SocialiteFacade;

class SocialController extends Controller
{
    /**
     * Redirect to Google OAuth
     */
    public function redirectGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle Google OAuth callback
     */
    public function callbackGoogle()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Đăng nhập Google thất bại. Vui lòng thử lại.');
        }

        // Ensure email exists
        if (!$googleUser->getEmail()) {
            return redirect()->route('login')->with('error', 'Không thể lấy email từ tài khoản Google. Vui lòng đăng nhập bằng email/mật khẩu.');
        }

        // Find or create user (use `roleId` column as defined in migration)
        $patientRoleId = Role::where('name', 'PATIENT')->first()?->id ?? 3;

        $user = User::firstOrCreate(
            ['email' => $googleUser->getEmail()],
            [
                'name' => $googleUser->getName() ?? 'Google User',
                'password' => Hash::make('social_' . uniqid()),
                'avatar' => $googleUser->getAvatar(),
                'roleId' => $patientRoleId,
                'isActive' => true,
            ]
        );

        // Kiểm tra trạng thái khóa tài khoản
        if (!$user->isActive) {
            return redirect()->route('login')->with('error', 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên.');
        }

        // Ensure user has a role (check `roleId`)
        if (!$user->roleId) {
            $user->update(['roleId' => $patientRoleId]);
        }

        Auth::login($user, remember: true);

        // Load role relation to ensure it's available
        $user->load('role');

        // If doctor, inject into session
        if ($user->role && $user->role->name === 'DOCTOR') {
            $doctorData = [
                'id' => $user->id,
                'fullname' => $user->name,
                'speciality' => $user->speciality ?? 'Chưa có chuyên khoa',
                'avatar' => $user->avatar_url,
                'isActive' => $user->isActive ?? true,
            ];
            session()->put('doctor', (object) $doctorData);
        }

        // Regenerate session AFTER setting data
        session()->regenerate();
        session()->put('session_version', (int) ($user->session_version ?? 1));

        // Redirect based on role
        return $this->redirectByRole($user);
    }

    private function redirectByRole($user)
    {
        $role = $user->role?->name;

        return match ($role) {
            'ADMIN' => redirect()->route('admin.dashboard'),
            'DOCTOR' => redirect()->route('bacsilog'),
            'PATIENT' => redirect()->route('benhnhanlog'),
            'SUPPORTER' => redirect()->route('home'),
            default => redirect()->route('home'),
        };
    }
}
