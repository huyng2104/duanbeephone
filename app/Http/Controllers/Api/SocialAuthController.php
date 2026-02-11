<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    protected array $providers = ['google', 'facebook'];

    protected function ensureProvider(string $provider): void
    {
        if (! in_array($provider, $this->providers, true)) {
            abort(404);
        }
    }

    public function redirect(Request $request, string $provider)
    {
        $this->ensureProvider($provider);

        $redirect = $request->query('redirect');
        $driver = Socialite::driver($provider)->stateless();

        if ($redirect) {
            $driver->with(['state' => base64_encode($redirect)]);
        }

        return $driver->redirect();
    }

    public function callback(Request $request, string $provider)
    {
        $this->ensureProvider($provider);

        try {
            $socialUser = Socialite::driver($provider)->stateless()->user();
        } catch (\Throwable $e) {
            return $this->redirectWithError($request, 'Đăng nhập thất bại');
        }

        $email = $socialUser->getEmail();

        $user = User::where('provider', $provider)
            ->where('provider_id', $socialUser->getId())
            ->first();

        if (! $user && $email) {
            $user = User::where('email', $email)->first();
        }

        if (! $user) {
            $user = User::create([
                'name' => $socialUser->getName() ?: ($socialUser->getNickname() ?: 'Người dùng'),
                'email' => $email ?: $provider . '_' . $socialUser->getId() . '@oauth.local',
                'password' => Str::random(32),
                'role' => 'user',
                'provider' => $provider,
                'provider_id' => $socialUser->getId(),
                'avatar_path' => $socialUser->getAvatar(),
            ]);
        } else {
            $updates = [];

            if (! $user->provider) {
                $updates['provider'] = $provider;
            }

            if (! $user->provider_id) {
                $updates['provider_id'] = $socialUser->getId();
            }

            if (! $user->avatar_path && $socialUser->getAvatar()) {
                $updates['avatar_path'] = $socialUser->getAvatar();
            }

            if ($email && $user->email !== $email) {
                $updates['email'] = $email;
            }

            if ($socialUser->getName() && $user->name !== $socialUser->getName()) {
                $updates['name'] = $socialUser->getName();
            }

            if ($updates) {
                $user->update($updates);
            }
        }

        $token = $user->createToken('api-token')->plainTextToken;
        $redirectUrl = $this->getRedirectUrl($request);
        $separator = Str::contains($redirectUrl, '?') ? '&' : '?';

        return redirect()->away($redirectUrl . $separator . 'token=' . urlencode($token));
    }

    protected function getRedirectUrl(Request $request): string
    {
        $state = $request->input('state');
        if ($state) {
            $decoded = base64_decode($state, true);
            if ($decoded) {
                return $decoded;
            }
        }

        $base = rtrim(config('services.frontend_url', 'http://localhost:5173'), '/');
        return $base . '/login';
    }

    protected function redirectWithError(Request $request, string $message)
    {
        $redirectUrl = $this->getRedirectUrl($request);
        $separator = Str::contains($redirectUrl, '?') ? '&' : '?';

        return redirect()->away($redirectUrl . $separator . 'error=' . urlencode($message));
    }
}
