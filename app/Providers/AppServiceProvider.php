<?php

namespace App\Providers;

use App\Models\User;
use App\Support\AuthAudit;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Events\Failed as LoginFailed;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\PasswordResetLinkSent;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Laravel\Fortify\Events\RecoveryCodeReplaced;
use Laravel\Fortify\Events\RecoveryCodesGenerated;
use Laravel\Fortify\Events\TwoFactorAuthenticationChallenged;
use Laravel\Fortify\Events\TwoFactorAuthenticationConfirmed;
use Laravel\Fortify\Events\TwoFactorAuthenticationDisabled;
use Laravel\Fortify\Events\TwoFactorAuthenticationEnabled;
use Laravel\Fortify\Events\TwoFactorAuthenticationFailed;
use Laravel\Fortify\Events\ValidTwoFactorAuthenticationCodeProvided;
use Laravel\Fortify\Fortify;
use Laravel\Passkeys\Events\PasskeyDeleted;
use Laravel\Passkeys\Events\PasskeyRegistered;
use Laravel\Passkeys\Events\PasskeyVerified;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        $this->configureAuthAuditEvents();
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }

    /**
     * Record authentication-sensitive events without storing secrets.
     */
    protected function configureAuthAuditEvents(): void
    {
        Event::listen(Login::class, function (Login $event): void {
            AuthAudit::record('login_success', [
                'actor' => $event->user,
                'target' => $event->user,
                'guard' => $event->guard,
                'success' => true,
            ]);
        });

        Event::listen(LoginFailed::class, function (LoginFailed $event): void {
            $request = request();
            $identifier = $event->credentials[Fortify::username()]
                ?? $event->credentials['email']
                ?? null;
            $target = $event->user ?? (
                is_string($identifier)
                    ? User::query()->where(Fortify::username(), $identifier)->first()
                    : null
            );

            AuthAudit::record('login_failure', [
                'target' => $target ?? $request->attributes->get('auth.failure_target_user_id'),
                'login_identifier' => $identifier,
                'guard' => $event->guard,
                'success' => false,
                'failure_reason_code' => $request->attributes->get(
                    'auth.failure_reason_code',
                    $target instanceof User && ! $target->isActive() ? 'account_not_active' : 'invalid_credentials',
                ),
            ]);
        });

        Event::listen(Lockout::class, fn (Lockout $event) => AuthAudit::record('login_lockout', [
            'request' => $event->request,
            'login_identifier' => $event->request->input(Fortify::username()),
            'success' => false,
            'failure_reason_code' => 'rate_limited',
        ]));

        Event::listen(Logout::class, fn (Logout $event) => AuthAudit::record('logout', [
            'actor' => $event->user,
            'target' => $event->user,
            'guard' => $event->guard,
            'success' => true,
        ]));

        Event::listen(Registered::class, fn (Registered $event) => AuthAudit::record('registration_completed', [
            'actor' => $event->user,
            'target' => $event->user,
            'success' => true,
        ]));

        Event::listen(PasswordResetLinkSent::class, fn (PasswordResetLinkSent $event) => AuthAudit::record('password_reset_requested', [
            'target' => $event->user,
            'login_identifier' => $event->user->getEmailForPasswordReset(),
            'success' => true,
        ]));

        Event::listen(PasswordReset::class, fn (PasswordReset $event) => AuthAudit::record('password_reset_completed', [
            'actor' => $event->user,
            'target' => $event->user,
            'success' => true,
        ]));

        Event::listen(Verified::class, fn (Verified $event) => AuthAudit::record('email_verified', [
            'actor' => $event->user,
            'target' => $event->user,
            'success' => true,
        ]));

        Event::listen(TwoFactorAuthenticationChallenged::class, fn (TwoFactorAuthenticationChallenged $event) => AuthAudit::record('mfa_challenge_started', [
            'target' => $event->user,
            'success' => true,
            'mfa_required' => true,
        ]));

        Event::listen(ValidTwoFactorAuthenticationCodeProvided::class, fn (ValidTwoFactorAuthenticationCodeProvided $event) => AuthAudit::record('mfa_challenge_passed', [
            'actor' => $event->user,
            'target' => $event->user,
            'success' => true,
            'mfa_required' => true,
            'mfa_passed' => true,
        ]));

        Event::listen(TwoFactorAuthenticationFailed::class, fn (TwoFactorAuthenticationFailed $event) => AuthAudit::record('mfa_challenge_failed', [
            'target' => $event->user,
            'success' => false,
            'failure_reason_code' => 'mfa_failed',
            'mfa_required' => true,
            'mfa_passed' => false,
        ]));

        Event::listen(TwoFactorAuthenticationEnabled::class, fn (TwoFactorAuthenticationEnabled $event) => AuthAudit::record('mfa_enabled', [
            'actor' => $event->user,
            'target' => $event->user,
            'success' => true,
        ]));

        Event::listen(TwoFactorAuthenticationConfirmed::class, fn (TwoFactorAuthenticationConfirmed $event) => AuthAudit::record('mfa_confirmed', [
            'actor' => $event->user,
            'target' => $event->user,
            'success' => true,
            'mfa_passed' => true,
        ]));

        Event::listen(TwoFactorAuthenticationDisabled::class, fn (TwoFactorAuthenticationDisabled $event) => AuthAudit::record('mfa_disabled', [
            'actor' => $event->user,
            'target' => $event->user,
            'success' => true,
        ]));

        Event::listen(RecoveryCodesGenerated::class, fn (RecoveryCodesGenerated $event) => AuthAudit::record('mfa_recovery_codes_generated', [
            'actor' => $event->user,
            'target' => $event->user,
            'success' => true,
        ]));

        Event::listen(RecoveryCodeReplaced::class, fn (RecoveryCodeReplaced $event) => AuthAudit::record('mfa_recovery_code_used', [
            'actor' => $event->user,
            'target' => $event->user,
            'success' => true,
            'mfa_required' => true,
            'mfa_passed' => true,
        ]));

        Event::listen(PasskeyVerified::class, fn (PasskeyVerified $event) => AuthAudit::record('passkey_verified', [
            'actor' => $event->user,
            'target' => $event->user,
            'success' => true,
        ]));

        Event::listen(PasskeyRegistered::class, fn (PasskeyRegistered $event) => AuthAudit::record('passkey_registered', [
            'actor' => $event->user,
            'target' => $event->user,
            'success' => true,
        ]));

        Event::listen(PasskeyDeleted::class, fn (PasskeyDeleted $event) => AuthAudit::record('passkey_deleted', [
            'actor' => $event->user,
            'target' => $event->user,
            'success' => true,
        ]));
    }
}
