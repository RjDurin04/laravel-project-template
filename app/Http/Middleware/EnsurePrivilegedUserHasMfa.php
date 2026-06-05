<?php

namespace App\Http\Middleware;

use App\Enums\Permission;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePrivilegedUserHasMfa
{
    private const PRIVILEGED_PERMISSIONS = [
        Permission::AccessAdmin->value,
        Permission::ManageUsers->value,
        Permission::ManageSettings->value,
    ];

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user instanceof User || ! $this->requiresMfa($user)) {
            return $next($request);
        }

        if ($user->hasEnabledTwoFactorAuthentication()) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            abort(403, 'Two-factor authentication is required for this area.');
        }

        return redirect()
            ->route('security.edit')
            ->withErrors(['two_factor' => 'Two-factor authentication is required for this area.']);
    }

    private function requiresMfa(User $user): bool
    {
        foreach (self::PRIVILEGED_PERMISSIONS as $permission) {
            if ($user->can($permission)) {
                return true;
            }
        }

        return false;
    }
}
