<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        try {
            if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
                RateLimiter::hit($this->throttleKey());

                throw ValidationException::withMessages([
                    'email' => trans('auth.failed'),
                ]);
            }
        } catch (\RuntimeException $e) {
            // Some legacy seeds/DBs may contain non-bcrypt (or even plain) passwords.
            // In local/debug, try to verify using other common formats and migrate to bcrypt.
            if (! (app()->environment('local') || (bool) config('app.debug'))) {
                throw $e;
            }

            $email = (string) $this->string('email');
            $plainPassword = (string) $this->string('password');
            $user = User::query()->where('email', $email)->first();

            $verified = false;
            if ($user && is_string($user->password) && $user->password !== '') {
                $stored = $user->password;

                if (str_starts_with($stored, '$argon2id$')) {
                    $verified = Hash::driver('argon2id')->check($plainPassword, $stored);
                } elseif (str_starts_with($stored, '$argon$')) {
                    $verified = Hash::driver('argon')->check($plainPassword, $stored);
                } elseif (! str_starts_with($stored, '$')) {
                    // Likely plain text (dev-only). Use constant-time compare.
                    $verified = hash_equals($stored, $plainPassword);
                }
            }

            if (! $verified || ! $user) {
                RateLimiter::hit($this->throttleKey());

                throw ValidationException::withMessages([
                    'email' => trans('auth.failed'),
                ]);
            }

            // Migrate to bcrypt and log the user in.
            $user->password = $plainPassword;
            $user->save();
            Auth::login($user, $this->boolean('remember'));
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
