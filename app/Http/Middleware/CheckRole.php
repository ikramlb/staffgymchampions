<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $role
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // 1. Check wach l-user m-connecti أصلاً
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // 2. Check wach l-compte dyalou baqi khdam (Status)
        // Ila kan account deactivated, k-n-khirjouh (Logout) w n-siftouh l-login
        if (!$user->is_active) {
            Auth::logout();
            
            // Kan-khwiw l-session bach n-t-akkdo belli mamsahch ghir l-cookie
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['username' => 'Your account has been deactivated. Contact the owner.']);
        }

        // 3. Check wach 3ndou l-role li m-déclari f l-route
        if ($user->role !== $role) {
            // Ila mchi howa hadak l-role, kan-redirigiwh 3la hssab chkou fihoum
            // (L-Owner l-dashboard dyalou, w l-Staff l-page d-members)
            return $user->isOwner() 
                ? redirect()->route('owner.dashboard') 
                : redirect()->route('staff.members.index');
        }

        return $next($request);
    }
}