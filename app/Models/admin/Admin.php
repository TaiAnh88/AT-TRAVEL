<?php

namespace App\Models\admin;

use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\admin\Chat;

class Admin extends Authenticatable
{
    protected $table = 'tbl_admin';
    protected $primaryKey = 'adminid';
    public $timestamps = false;

    protected $fillable = [
        'userName',
        'passWord',
        'email',
        'createdDate',
    ];

    protected $hidden = ['passWord'];

    // Laravel mặc định dùng "password", ta đổi lại để Auth hoạt động đúng
    public function getAuthPassword()
    {
        return $this->passWord;
    }
    public function chats()
    {
        return $this->hasMany(Chat::class, 'adminid', 'id');
    }
}
