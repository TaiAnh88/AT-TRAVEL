<?php

namespace App\Http\Controllers\clients;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\clients\User;
use Carbon\Carbon;

class RegistrationController extends Controller
{
    public function store(Request $request){
        
        // Validate dữ liệu
    $request->validate([
        'userName' => 'required|string|max:50',
        'email' => 'required|email|unique:tbl_users,email',
        'passWord' => 'required|min:6|confirmed',
    ]);

    // Lưu vào CSDL
    User::create([
        'userName' => $request->userName,
        'email' => $request->email,
        'passWord' => Hash::make($request->passWord),
        'phoneNumber' => $request->phone ?? null,
        'address' => $request->address ?? null,
        'ipAddress' => $request->ip(),
        'isActive' => 'y',
        'status' => null,
        'createDate' => Carbon::now(),
        'updateDate' => Carbon::now(),
    ]);

    return redirect()->route('login')->with('success', 'Đăng ký thành công! Hãy đăng nhập.');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Đăng ký';
        return view('clients.registration',compact('title'));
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
    public function destroy(string $id)
    {
        //
    }
}
