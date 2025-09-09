<?php

namespace App\Http\Middleware;

use App\Models\Role;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $roleName): Response
    {
        // Get the role from DB
        $role = Role::where('name', $roleName)->first();

        // Check if role exists
        if (!$role) {
            $notification = [
                'message' => "Unauthorized access - Role not found",
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification, 403);
        }

        // Check if user is authenticated, has correct role, and is active
        if (Auth::check() && Auth::user()->role_id == $role->id && Auth::user()->status == 1) {
            return $next($request);
        }

        $notification = [
            'message' => "Unauthorized access",
            'alert-type' => 'error'
        ];
        return redirect()->back()->with($notification, 403);
    }
}
