<?php

namespace App\Http\Controllers\clients;

use App\Http\Controllers\Controller;
use App\Models\clients\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\clients\Booking;
use App\Models\clients\Checkout;
use App\Models\clients\Tour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function store(Request $request){
        $request->validate([
            'email'=> 'required|email',
            'passWord' =>  'required'
        ]);

        $user = User::where('email',$request->email)->first();

        if($user && Hash::check($request->passWord,$user->passWord)){
            Auth::login($user);
            // Lưu session đăng nhập
        Session::put('user', [
            'userid' => $user->userid,
            'userName' => $user->userName,
            'email' => $user->email
        ]);
        Session::put('useName', $user->userName);

        //return redirect()->route('home')->with('success', 'Đăng nhập thành công!');
    //}else {
       // return back()->withErrors(['email' => 'Email hoặc mật khẩu không đúng!']);
   // }
         //THÊM DÒNG NÀY ĐỂ ĐỒNG BỘ VỚI HEADER
            Session::put('useName', $user->userName);
            return redirect()->route('home')->with('success', 'Đăng nhập thành công!');
            }else {
           return back()->withErrors(['email' => 'Email hoặc mật khẩu không đúng!']);
            }
    }
    public function destroy()
        {
            Session::forget('user');
            Session::forget('useName');
            return redirect()->route('login')->with('success', 'Đã đăng xuất.');
        }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        
        $title = 'Đăng nhập';
        // Lưu URL trước đó để redirect sau khi login
        if (!$request->session()->has('url.intended')) {
            session(['url.intended' => url()->previous()]);
        }
        return view('clients.login',compact('title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

 

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */

    
   
}
