<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Admin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $id_util = session()->get('id_util');
        $role = session()->get('role');
        
        if ($id_util && $role != 'Administrateur') {
            session()->forget('id_util');
            return redirect('/auths/login');
        }
        return $next($request);
    }
}
