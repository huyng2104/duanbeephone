<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;
use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class PasswordController extends Controller
{
    public function forgot(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $email = trim(mb_strtolower($request->input('email')));
        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

        if (! $user) {
            return response()->json(['message' => 'Không tìm thấy tài khoản với email này.'], 422);
        }

        $throttleSeconds = (int) config('auth.passwords.' . config('auth.defaults.passwords') . '.throttle', 60);
        $existing = DB::table('password_reset_tokens')->where('email', $user->email)->first();
        if ($existing && $existing->created_at) {
            $nextAllowed = Carbon::parse($existing->created_at)->addSeconds($throttleSeconds);
            if (Carbon::now()->lessThan($nextAllowed)) {
                return response()->json(['message' => 'Vui lòng chờ ít phút trước khi thử lại.'], 429);
            }
        }

        $code = (string) random_int(100000, 999999);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($code),
                'created_at' => Carbon::now(),
            ]
        );

        $expireMinutes = (int) config('auth.passwords.' . config('auth.defaults.passwords') . '.expire', 60);
        $user->notify(new ResetPasswordNotification($code, $expireMinutes));

        return response()->json(['message' => 'Đã gửi mã xác nhận về email.']);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'code' => ['required', 'digits:6'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $email = trim(mb_strtolower($request->input('email')));
        $code = $request->input('code');

        $record = DB::table('password_reset_tokens')->where('email', $email)->first();
        if (! $record) {
            return response()->json(['message' => 'Mã xác nhận không hợp lệ hoặc đã hết hạn.'], 422);
        }

        $expireMinutes = (int) config('auth.passwords.' . config('auth.defaults.passwords') . '.expire', 60);
        if ($record->created_at && Carbon::parse($record->created_at)->addMinutes($expireMinutes)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            return response()->json(['message' => 'Mã xác nhận đã hết hạn.'], 422);
        }

        if (! Hash::check($code, $record->token)) {
            return response()->json(['message' => 'Mã xác nhận không đúng.'], 422);
        }

        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();
        if (! $user) {
            return response()->json(['message' => 'Không tìm thấy tài khoản với email này.'], 422);
        }

        $user->forceFill([
            'password' => Hash::make($request->input('password')),
            'remember_token' => Str::random(60),
        ])->save();

        DB::table('password_reset_tokens')->where('email', $email)->delete();

        event(new PasswordReset($user));

        return response()->json(['message' => 'Đặt lại mật khẩu thành công.']);
    }

    public function verifyCode(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'code' => ['required', 'digits:6'],
        ]);

        $email = trim(mb_strtolower($request->input('email')));
        $code = $request->input('code');

        $record = DB::table('password_reset_tokens')->where('email', $email)->first();
        if (! $record) {
            return response()->json(['message' => 'Mã xác nhận không hợp lệ hoặc đã hết hạn.'], 422);
        }

        $expireMinutes = (int) config('auth.passwords.' . config('auth.defaults.passwords') . '.expire', 60);
        if ($record->created_at && Carbon::parse($record->created_at)->addMinutes($expireMinutes)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            return response()->json(['message' => 'Mã xác nhận đã hết hạn.'], 422);
        }

        if (! Hash::check($code, $record->token)) {
            return response()->json(['message' => 'Mã xác nhận không đúng.'], 422);
        }

        return response()->json(['message' => 'Mã xác nhận hợp lệ.']);
    }
}
