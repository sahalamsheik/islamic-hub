<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle($request, Closure $next, ...$roles)
    {
        $user = Auth::user();
        if(!$user){
            return redirect()->route('login');
        }
        if(!$user->approved){
            Auth::logout();
            return redirect()->route('login')->withErrors(['Your account is not approved yet.']);
        }

        if(empty($roles)) return $next($request);

        if(!in_array($user->role,$roles)){
            abort(403,'Unauthorized.');
        }
        return $next($request);
    }
}
