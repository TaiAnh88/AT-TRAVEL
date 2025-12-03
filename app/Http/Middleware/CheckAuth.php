<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CheckAuth
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Kiểm tra session user tồn tại
        if (!Session::has('user')) {
            // Lưu URL hiện tại để redirect sau khi login
            Session::put('url.intended', $request->fullUrl());
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập để đặt tour.');
        }

        return $next($request);
    }
}