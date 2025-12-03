<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Models\admin\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'userName' => 'required',
            'passWord' => 'required',
        ]);

        $credentials = [
            'userName' => $request->userName,
            'password' => $request->passWord,
        ];

        // Auth::attempt chỉ nhận "password" => nên ta cần đổi cột ở model như ở trên
        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/admin/master');
        }

        return back()->withErrors(['userName' => 'Tên đăng nhập hoặc mật khẩu không đúng']);
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/admin/login');
    }
}
