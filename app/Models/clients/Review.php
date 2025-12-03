<?php

namespace App\Models\clients;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $table = 'tbl_reviews';
    protected $primaryKey = 'reviewid';
    public $timestamps = false; // vì bảng có cột timestamp thủ công

    protected $fillable = [
        'tourid',
        'userid',
        'rating',
        'comment',
        'timestamp'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'userid', 'userid');
    }

    public function tour()
    {
        return $this->belongsTo(Tours::class, 'tourid', 'tourid');
    }
}
