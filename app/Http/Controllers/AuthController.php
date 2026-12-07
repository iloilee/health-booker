<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AnubisMailHubService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Password;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);

        if (!$this->verifyTurnstile($request)) {
            return back()->withErrors([
                'email' => 'Xác minh bảo mật thất bại. Vui lòng thử lại.'
            ])->withInput($request->except('password'));
        }

        $credentials = $request->only('email', 'password');
        $user = User::where('email', $request->email)->first();

        if ($user) {
            // Kiểm tra trạng thái tài khoản
            if ($user->isActive == 0) {
                return back()->withErrors([
                    'email' => 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên.'
                ])->withInput($request->except('password'));
            }
            
            // Kiểm tra mật khẩu
            if (!Hash::check($request->password, $user->password)) {
                return back()->withErrors([
                    'email' => 'Email hoặc mật khẩu không đúng'
                ])->withInput($request->except('password'));
            }
            
            // Đăng nhập thủ công
            Auth::login($user);
            $request->session()->regenerate();
            $request->session()->put('session_version', (int) ($user->session_version ?? 1));

            // Xử lý dựa trên vai trò (giữ nguyên logic cũ)
            if ($user->role->name === 'DOCTOR') {
                $doctorData = [
                    'id' => $user->id,
                    'fullname' => $user->name,   
                    'speciality' => $user->speciality ?? 'Chưa có chuyên khoa',
                    'avatar' => $user->avatar_url,
                    'is_active' => $user->is_active ?? 1,
                ];
                $request->session()->put('doctor', (object) $doctorData);
            }

            $role = $user->role->name;
            if ($role === 'ADMIN') return redirect()->route('admin.dashboard');
            if ($role === 'DOCTOR') return redirect()->route('bacsilog');
            if ($role === 'PATIENT') return redirect()->route('benhnhanlog');
            if ($role === 'SUPPORTER') return redirect()->route('home');
        }

        return back()->withErrors([
            'email' => 'Email hoặc mật khẩu không đúng'
        ])->withInput($request->except('password'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function registerForm()
    {
        return view('auth.dangki');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ], [
            'name.required' => 'Tên không được để trống',
            'name.string' => 'Tên phải là chữ',
            'name.max' => 'Tên không được quá 255 ký tự',
            'email.required' => 'Email không được để trống',
            'email.email' => 'Email không đúng định dạng',
            'email.unique' => 'Email đã tồn tại',
            'password.required' => 'Mật khẩu không được để trống',
            'password.min' => 'Mật khẩu phải từ 6 ký tự trở lên',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp',
        ]);

        if (!$this->verifyTurnstile($request)) {
            return back()->withErrors([
                'email' => 'Xác minh bảo mật thất bại. Vui lòng thử lại.'
            ])->withInput($request->except('password', 'password_confirmation'));
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'roleId' => 3, //patient
        ]);

        return view('auth.dangki', ['success' => 'Đăng ký thành công! Chuyển sang trang đăng nhập...']);
    }

    public function forgotPasswordForm() {
        return view('auth.quenmatkhau');
    }
    public function resetPasswordForm($token)
    {
        return view('auth.resetpassword', ['token' => $token]);
    }

    public function sendOtp(Request $request, AnubisMailHubService $mailHub)
    {
        $request->validate([
            'email' => 'required|email',
            'lang' => 'nullable|in:vi,en',
        ], [
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
        ]);

        if (!$this->verifyTurnstile($request)) {
            return back()->withErrors([
                'email' => 'Xác minh bảo mật thất bại. Vui lòng thử lại.',
            ])->withInput($request->only('email'));
        }

        $email = strtolower(trim((string) $request->email));
        $lang = $request->input('lang', 'vi') === 'en' ? 'en' : 'vi';

        // 60-second resend cooldown
        $recentOtp = DB::table('password_reset_otps')
            ->where('email', $email)
            ->whereNull('used_at')
            ->orderByDesc('id')
            ->first();

        if ($recentOtp && $recentOtp->created_at) {
            $createdAt = Carbon::parse($recentOtp->created_at);
            $elapsed = (int) $createdAt->diffInSeconds(now());
            if ($elapsed < 60) {
                $remaining = 60 - $elapsed;
                return back()
                    ->withErrors(['email' => "Vui lòng đợi {$remaining} giây trước khi gửi lại mã OTP."])
                    ->with([
                        'otp_step' => 2,
                        'otp_email' => $email,
                        'otp_cooldown' => $remaining,
                    ]);
            }
        }

        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

        if ($user && (bool) $user->isActive) {
            DB::table('password_reset_otps')
                ->where('email', $email)
                ->whereNull('used_at')
                ->update(['used_at' => now()]);

            $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $otpHash = $this->hashOtp($email, $otp);

            $otpId = DB::table('password_reset_otps')->insertGetId([
                'email' => $email,
                'otp_hash' => $otpHash,
                'attempts' => 0,
                'expires_at' => now()->addMinutes(10),
                'used_at' => null,
                'created_at' => now(),
            ]);

            try {
                $mailHub->sendOtpReset($email, $otp, $lang, 10);
            } catch (\Throwable $e) {
                DB::table('password_reset_otps')->where('id', $otpId)->delete();
                \Log::warning('Password reset OTP mail failed: ' . $e->getMessage());

                return back()->withErrors([
                    'email' => 'Hệ thống gửi email chưa sẵn sàng. Vui lòng thử lại sau.',
                ])->withInput($request->only('email'));
            }
        }

        return back()->with([
            'success' => 'Nếu email tồn tại trong hệ thống, mã OTP 6 chữ số đã được gửi. Vui lòng kiểm tra hộp thư (hiệu lực 10 phút).',
            'otp_step' => 2,
            'otp_email' => $email,
            'otp_cooldown' => 60,
        ]);
    }

    public function resetPasswordWithOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6',
            'password' => 'required|min:6|confirmed',
        ], [
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'otp.required' => 'Vui lòng nhập mã OTP 6 chữ số.',
            'otp.digits' => 'Mã OTP phải gồm đúng 6 chữ số.',
            'password.required' => 'Vui lòng nhập mật khẩu mới.',
            'password.min' => 'Mật khẩu mới phải ít nhất 6 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu mới không khớp.',
        ]);

        $email = strtolower(trim((string) $request->email));
        $record = DB::table('password_reset_otps')
            ->where('email', $email)
            ->whereNull('used_at')
            ->orderByDesc('id')
            ->first();

        if (!$record) {
            return back()
                ->withErrors(['otp' => 'Mã OTP không hợp lệ hoặc đã hết hạn.'])
                ->with(['otp_step' => 2, 'otp_email' => $email])
                ->withInput($request->except('password', 'password_confirmation'));
        }

        if (now()->gt(Carbon::parse($record->expires_at))) {
            DB::table('password_reset_otps')
                ->where('id', $record->id)
                ->update(['used_at' => now()]);

            return back()
                ->withErrors(['otp' => 'Mã OTP đã hết hạn. Vui lòng yêu cầu mã mới.'])
                ->with(['otp_step' => 1, 'otp_email' => $email])
                ->withInput($request->only('email'));
        }

        $expectedHash = $this->hashOtp($email, (string) $request->otp);
        if (!hash_equals((string) $record->otp_hash, $expectedHash)) {
            $newAttempts = ((int) $record->attempts) + 1;
            $update = ['attempts' => $newAttempts];
            if ($newAttempts >= 5) {
                $update['used_at'] = now();
            }

            DB::table('password_reset_otps')->where('id', $record->id)->update($update);

            if ($newAttempts >= 5) {
                return back()
                    ->withErrors(['otp' => 'Bạn đã nhập sai mã OTP quá 5 lần. Mã đã bị thu hồi, vui lòng yêu cầu mã mới.'])
                    ->with(['otp_step' => 1, 'otp_email' => $email])
                    ->withInput($request->only('email'));
            }

            $remaining = 5 - $newAttempts;
            return back()
                ->withErrors(['otp' => "Mã OTP không chính xác. Còn {$remaining} lần thử."])
                ->with(['otp_step' => 2, 'otp_email' => $email])
                ->withInput($request->except('password', 'password_confirmation'));
        }

        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();
        if (!$user || !(bool) $user->isActive) {
            DB::table('password_reset_otps')->where('id', $record->id)->update(['used_at' => now()]);
            return back()
                ->withErrors(['email' => 'Tài khoản không hợp lệ hoặc đã bị khóa.'])
                ->with(['otp_step' => 1]);
        }

        DB::transaction(function () use ($email, $user, $request) {
            DB::table('password_reset_otps')
                ->where('email', $email)
                ->whereNull('used_at')
                ->update(['used_at' => now()]);

            $user->password = Hash::make($request->password);
            $this->revokeAllUserSessions($user);
        });

        return redirect()->route('login')->with(
            'success',
            'Đặt lại mật khẩu thành công! Tất cả phiên đăng nhập cũ đã được đăng xuất. Mời bạn đăng nhập lại.'
        );
    }

    public function sendResetLink(Request $request)
    {
        return $this->sendOtp($request, app(AnubisMailHubService::class));
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:6|confirmed',
            'token' => 'required'
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->password = Hash::make($password);
                $this->revokeAllUserSessions($user);
            }
        );

        if ($status == Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('success', 'Đặt lại mật khẩu thành công! Mời bạn đăng nhập.');
        }

        return back()->withErrors(['email' => 'Token không hợp lệ hoặc đã hết hạn!']);
    }
    public function changePasswordForm()
    {
        return view('auth.changepassword'); 
    }
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ], [
            'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại',
            'new_password.required' => 'Vui lòng nhập mật khẩu mới',
            'new_password.min' => 'Mật khẩu mới phải ít nhất 6 ký tự',
            'new_password.confirmed' => 'Xác nhận mật khẩu mới không khớp',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không đúng']);
        }

        $user->password = Hash::make($request->new_password);
        $this->revokeAllUserSessions($user, $request->session()->getId());
        $request->session()->put('session_version', (int) $user->session_version);

        return back()->with('success', 'Đổi mật khẩu thành công!');
    }

    private function hashOtp(string $email, string $otp): string
    {
        return hash_hmac('sha256', strtolower(trim($email)) . '|' . $otp, (string) config('app.key'));
    }

    private function verifyTurnstile(Request $request): bool
    {
        $secret = trim((string) config('services.turnstile.secret_key', ''));
        if ($secret === '') {
            return true;
        }

        $token = trim((string) $request->input('cf-turnstile-response', ''));
        if ($token === '') {
            return false;
        }

        try {
            $response = Http::asForm()->timeout(8)->post(
                'https://challenges.cloudflare.com/turnstile/v0/siteverify',
                [
                    'secret' => $secret,
                    'response' => $token,
                    'remoteip' => $request->ip(),
                ]
            );

            return $response->successful() && (bool) $response->json('success');
        } catch (\Throwable $e) {
            \Log::warning('Turnstile verification error: ' . $e->getMessage());
            return false;
        }
    }

    private function revokeAllUserSessions(User $user, ?string $exceptSessionId = null): void
    {
        $user->session_version = ((int) ($user->session_version ?? 1)) + 1;
        $user->save();

        $query = DB::table('sessions')->where('user_id', $user->id);
        if ($exceptSessionId !== null && $exceptSessionId !== '') {
            $query->where('id', '!=', $exceptSessionId);
        }
        $query->delete();
    }
}

