<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckSessionVersion
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();
            $userVersion = (int) ($user->session_version ?? 1);

            if (!$request->session()->has('session_version')) {
                if ($userVersion === 1) {
                    $request->session()->put('session_version', 1);
                } else {
                    return $this->invalidateAndRedirect($request, 'Phiên đăng nhập đã hết hạn. Vui lòng đăng nhập lại.');
                }
            } elseif ((int) $request->session()->get('session_version') !== $userVersion) {
                return $this->invalidateAndRedirect($request, 'Phiên đăng nhập đã hết hạn do mật khẩu được thay đổi. Vui lòng đăng nhập lại.');
            }
        }

        return $next($request);
    }

    private function invalidateAndRedirect(Request $request, string $message): Response
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 401);
        }

        return redirect()->route('login')->with('error', $message);
    }
}
