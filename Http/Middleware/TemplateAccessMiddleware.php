<?php

namespace Modules\Plugins\TemplateModule\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TemplateAccessMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $permission = 'template.read')
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Check if user has the required permission
        if (!$user->hasPermission($permission)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Insufficient permissions to access template resources.',
                    'error' => 'FORBIDDEN'
                ], 403);
            }

            abort(403, 'Insufficient permissions to access template resources.');
        }

        // Add template context to request
        $request->merge(['template_context' => [
            'user_id' => $user->id,
            'permissions' => $user->getAllPermissions()->pluck('name')->toArray(),
            'role' => $user->getRoleNames()->first()
        ]]);

        return $next($request);
    }
}
