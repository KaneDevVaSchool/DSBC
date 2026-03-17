<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;

class GoogleAuthController extends Controller
{
    /**
     * Chuyển hướng đến Google OAuth
     */
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Xử lý callback từ Google OAuth
     */
    public function callback(): RedirectResponse|View
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (InvalidStateException $e) {
            Log::warning('Google OAuth invalid state', ['error' => $e->getMessage()]);

            return redirect()
                ->route('login')
                ->with('error', __('auth.google_session_expired'));
        } catch (\Throwable $e) {
            Log::error('Google OAuth callback error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()
                ->route('login')
                ->with('error', __('auth.google_login_failed'));
        }

        $email = strtolower($googleUser->getEmail());

        if (empty($email)) {
            return redirect()
                ->route('login')
                ->with('error', __('auth.google_no_email'));
        }

        if (!$this->isEmailAllowed($email)) {
            Log::info('Google login rejected - email not allowed', ['email' => $email]);

            return redirect()
                ->route('login')
                ->with('error', __('auth.email_not_allowed'));
        }

        $user = $this->findOrCreateUser($googleUser);
        Auth::login($user, remember: true);

        return redirect()->intended(config('google_auth.redirect_after_login'));
    }

    /**
     * Kiểm tra email có trong danh sách được phép
     */
    protected function isEmailAllowed(string $email): bool
    {
        $allowedEmails = config('google_auth.allowed_emails');

        if (!empty($allowedEmails) && in_array($email, $allowedEmails, true)) {
            return true;
        }

        if (config('google_auth.domain_restriction')) {
            $domain = substr(strrchr($email, '@'), 1);

            return in_array($domain, config('google_auth.allowed_domains', []), true);
        }

        return false;
    }

    /**
     * Tìm hoặc tạo user từ Google
     */
    protected function findOrCreateUser(mixed $googleUser): User
    {
        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        if ($user) {
            $user->update([
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'name' => $googleUser->getName() ?? $user->name,
            ]);

            return $user;
        }

        return User::create([
            'name' => $googleUser->getName() ?? $googleUser->getEmail(),
            'email' => $googleUser->getEmail(),
            'google_id' => $googleUser->getId(),
            'avatar' => $googleUser->getAvatar(),
            'email_verified_at' => now(),
            'password' => null,
        ]);
    }
}
