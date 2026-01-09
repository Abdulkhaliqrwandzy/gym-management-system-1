<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;
use Symfony\Component\HttpFoundation\Response;

class ValidateAdminCount
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check if trying to assign admin role
        if ($request->has('role') && $request->role === 'admin') {
            if (User::getAdminCount() >= 3) {
                return redirect()->back()->withErrors([
                    'role' => 'Maximum 3 admin users allowed.'
                ]);
            }
        }

        return $next($request);
    }
}
