<?php

namespace App\Models\clients;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;


class User extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $table = 'tbl_users';
    protected $primaryKey = 'userid';
    public $timestamps = false;

    protected $fillable = [
        'userName',
        'passWord',
        'email',
        'phoneNumber',
        'address',
        'ipAddress',
        'isActive',
        'status',
        'createDate',
        'updateDate'
    ];
     protected $hidden = ['passWord'];

    // Laravel dùng trường mật khẩu nào?
    public function getAuthPassword()
    {
        return $this->passWord;
    }

}
